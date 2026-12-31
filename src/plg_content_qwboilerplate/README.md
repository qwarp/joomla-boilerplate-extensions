# plg_content_qwboilerplate: a commented Joomla 6 content plugin starter

A native content plugin: service provider, event subscriber, typed events, `com_ajax`, its own database table, Web Asset Manager and plain JavaScript. No jQuery, no third-party libraries, no build step.

**Requires** Joomla 6.0+ and PHP 8.3+. **Tested on** Joomla 6.2.2, PHP 8.3 and PostgreSQL 16 with Cassiopeia.

## Quick start

1. **System > Install > Extensions**: upload `plg_content_qwboilerplate.zip`.
2. **System > Manage > Plugins**: open **Content - QWBoilerplate** and enable it. New plugins start disabled.
3. View any article. You should see a reading time above the text and "Was this helpful?" below it.
4. Type `{qwboilerplate}` or `{qwboilerplate title="My clock"}` in an article to add the server time box.
5. In the article editor, the **QWBoilerplate** tab sets a subtitle or turns the extras off for that article.

## Events used

| Event | Method | What it demonstrates |
|---|---|---|
| `onContentPrepare` | `replaceShortcodes` | Replacing tags in content |
| `onContentAfterTitle` | `showSubtitle` | HTML under the title |
| `onContentBeforeDisplay` | `showReadingTime` | HTML above the text |
| `onContentAfterDisplay` | `showFeedback` | HTML below the text |
| `onContentPrepareForm` | `addArticleFields` | Adding fields to the article editor |
| `onContentBeforeSave` | `cleanArticleFields` | Cleaning data before saving |
| `onContentAfterDelete` | `deleteArticleData` | Removing related rows |
| `onAjaxQWBoilerplate` | `handleAjax` | AJAX requests |

All are in `src/Extension/QWBoilerplate.php`. To add an event, add it to `getSubscribedEvents()` and write a method that takes the matching event class.

## Files

```
qwboilerplate.xml          Manifest and settings
services/provider.php    Entry point, dependency injection
src/Extension/           The plugin and its events
src/Helper/              Database queries
src/Field/               Custom settings field (vote totals)
forms/article.xml        Fields added to the article editor
tmpl/                    HTML layouts
sql/                     Install, uninstall and update scripts
media/                   JavaScript, CSS, asset registry
language/en-GB/          Text strings
script.php               Installer hooks
```

## AJAX

```
index.php?option=com_ajax&plugin=qwboilerplate&group=content&format=json&task=TASK
```

| Task | Method | Purpose |
|---|---|---|
| `time` | GET | Server time |
| `stats&article=ID` | GET | Vote totals |
| `vote` | POST | Save a vote (`article`, `vote=yes` or `no`) |

The response is `{"success":true,...,"data":[ result ]}`. `data` is a list, so the result is `data[0]`.

**To add a task:** add a line to the `match` in `handleAjax()`, write the method, and call `request(url, 'mytask')` in `qwboilerplate.js`.

## Security

- `com_ajax` checks nothing. Every task must do its own checks.
- Anything that changes data needs POST **and** a CSRF token. See `ajaxVote()`.
- Article ids come from the browser. `requireFeedbackArticle()` checks publish state and dates, category, access level, language and the plugin's settings.
- Escape output, bind database values, and use `textContent` in JavaScript.

## Voting and privacy

- One vote per logged-in user, or per IP address for guests. Voting again changes it.
- Guests behind the same network share one vote. Behind a proxy or CDN, configure the server to pass the real visitor IP.
- IP addresses are not stored. A keyed hash is, which is still pseudonymous personal data under some laws.
- There is no rate limit. Add one at the server, or choose **Logged in users**, if abuse matters.
- **Uninstalling deletes all votes.** Edit the `sql/uninstall.*.sql` files to keep them.

## Customising

**Layouts:** copy files from `tmpl/` to `templates/YOUR_TEMPLATE/html/plg_content_qwboilerplate/`. Keep the `data-pb-*` attributes.

**Order on the page:** other plugins also add content below articles, such as page navigation. Change the plugin order under **System > Manage > Plugins** (filter by type `content`).

**Database changes:** add `sql/updates/mysql/1.1.0.sql` and `sql/updates/postgresql/1.1.0.sql`, make the same change in both install files, and raise `<version>`.

## Make your own plugin from it

From the development kit folder:

```
php rename.php weather Smith
```

This creates `plg_content_weather/` with namespace `Smith\Plugin\Content\Weather`, including its event name, shortcode and table. Zip the **contents** of that folder and install it. It only makes content plugins: other plugin groups use different events.

## Troubleshooting

| Symptom | Likely cause |
|---|---|
| Nothing appears | Plugin not enabled, category not selected, or turned off on the article |
| Extras missing in blog or featured views | By design. Only the single article view shows them |
| Old page still shown | Clear the Joomla and browser caches |
| "This feature is not available" | Wrong task, or the article is not readable by this visitor |
| "The security token did not match" | Session expired. Reload the page |

## Releasing updates

Raise `<version>` in the manifest and in `joomla.asset.json`, host the zip and a file based on `updates.sample.xml`, then uncomment `<updateservers>`.

## Limits of testing

Installing, settings, the article editor, the display events, all three AJAX tasks, access checks, front-end article editing, page caching, permanent deletion, search indexing, the rename script and uninstalling were run on a test site.

**Not tested:** MySQL or MariaDB (including the MySQL SQL files), PHP 8.4 lazy loading, Joomla 6.0 and 6.1, multilingual sites, other templates, database upgrades between versions and remote update servers.

## References

- [Joomla manual: basic content plugin](https://manual.joomla.org/docs/next/building-extensions/plugins/basic-content-plugin/)
- [Joomla manual: plugin methods and arguments](https://manual.joomla.org/docs/next/building-extensions/plugins/methods-and-arguments/)
- [Joomla manual: plugin events](https://manual.joomla.org/docs/5.4/building-extensions/plugins/plugin-events/)
- [Joomla CMS source](https://github.com/joomla/joomla-cms/tree/6.2.2)
