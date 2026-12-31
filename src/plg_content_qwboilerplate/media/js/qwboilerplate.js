/**
 * @package     plg_content_qwboilerplate
 * @copyright   (C) 2026 Your Name
 * @license     GNU General Public License version 2 or later
 *
 * Plain JavaScript ES module: no jQuery and no build step.
 */

/**
 * Call the plugin through com_ajax.
 *
 * @param {string} baseUrl From the data-pb-url attribute.
 * @param {string} task    "time", "stats" or "vote".
 * @param {Object} options Optional: query (URL values), body (POST values).
 *
 * @returns {Promise<Object>} The plugin's result. Rejects with an Error.
 */
const request = async (baseUrl, task, { query = {}, body = null } = {}) => {
  const url = new URL(baseUrl, window.location.origin);

  Object.entries({ task, ...query }).forEach(([key, value]) => url.searchParams.set(key, value));

  let xhr;

  try {
    xhr = await Joomla.request({
      url: url.toString(),
      method: body ? 'POST' : 'GET',
      data: body ? new URLSearchParams(body).toString() : null,
      promise: true,
    });
  } catch (failedXhr) {
    // Any non 200 status rejects with the XHR object.
    xhr = failedXhr;
  }

  let response;

  try {
    response = JSON.parse(xhr.responseText);
  } catch {
    throw new Error(Joomla.Text._('PLG_CONTENT_QWBOILERPLATE_ERROR_GENERIC'));
  }

  if (!response.success) {
    throw new Error(response.message || Joomla.Text._('PLG_CONTENT_QWBOILERPLATE_ERROR_GENERIC'));
  }

  // Plugin results arrive as a list, one entry per plugin that answered.
  if (!response.data?.[0]) {
    throw new Error(Joomla.Text._('PLG_CONTENT_QWBOILERPLATE_ERROR_GENERIC'));
  }

  return response.data[0];
};

/** textContent never interprets HTML, which prevents injection. */
const setStatus = (root, message, isError = false) => {
  const status = root.querySelector('[data-pb-status]');

  status.textContent = message;
  status.classList.toggle('text-danger', isError);
};

const showCounts = (root, counts) => {
  const target = root.querySelector('[data-pb-counts]');

  if (target && counts) {
    target.textContent = Joomla.Text._('PLG_CONTENT_QWBOILERPLATE_COUNTS')
      .replace('{yes}', counts.yes)
      .replace('{no}', counts.no);
  }
};

/** Disable buttons while working, and report errors in one place. */
const run = async (root, action) => {
  const buttons = root.querySelectorAll('button');

  buttons.forEach((button) => { button.disabled = true; });
  setStatus(root, Joomla.Text._('PLG_CONTENT_QWBOILERPLATE_LOADING'));

  try {
    setStatus(root, await action());
  } catch (error) {
    setStatus(root, error.message, true);
  } finally {
    buttons.forEach((button) => { button.disabled = false; });
  }
};

// One delegated listener serves every widget on the page.
document.addEventListener('click', (event) => {
  const timeButton = event.target.closest('[data-pb-time]');
  const voteButton = event.target.closest('[data-pb-vote]');

  if (timeButton) {
    const root = timeButton.closest('[data-pb-box]');

    // GET example
    run(root, async () => (await request(root.dataset.pbUrl, 'time')).time);
  } else if (voteButton) {
    const root = voteButton.closest('[data-pb-feedback]');

    // POST example. Joomla.request adds the CSRF token header.
    run(root, async () => {
      const data = await request(root.dataset.pbUrl, 'vote', {
        body: { article: root.dataset.pbArticle, vote: voteButton.dataset.pbVote },
      });

      showCounts(root, data.counts);

      return data.message;
    });
  }
});

// Load current totals once the page is ready (GET example).
document.querySelectorAll('[data-pb-feedback]').forEach(async (root) => {
  if (!root.querySelector('[data-pb-counts]')) {
    return;
  }

  try {
    showCounts(root, await request(root.dataset.pbUrl, 'stats', {
      query: { article: root.dataset.pbArticle },
    }));
  } catch {
    // Totals are optional, so fail quietly.
  }
});
