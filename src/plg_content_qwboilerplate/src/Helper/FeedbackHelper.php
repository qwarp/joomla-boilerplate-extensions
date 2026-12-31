<?php

/**
 * @package     plg_content_qwboilerplate
 * @copyright   (C) 2026 Your Name
 * @license     GNU General Public License version 2 or later
 */

namespace QuantumWarp\Plugin\Content\QWBoilerplate\Helper;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * All database work for the plugin's own table.
 *
 * Rules used here: "#__" is replaced by the site's table prefix, identifiers go
 * through quoteName(), and values are always bound, never concatenated.
 */
class FeedbackHelper
{
    private const TABLE = '#__plg_content_qwboilerplate';

    public function __construct(private readonly DatabaseInterface $db)
    {
    }

    /**
     * Yes and no totals for one article, or for the whole site when id is 0.
     *
     * @return  array{yes: int, no: int}
     */
    public function getCounts(int $articleId = 0): array
    {
        $db    = $this->db;
        $query = $db->createQuery()
            ->select([$db->quoteName('vote'), 'COUNT(*) AS ' . $db->quoteName('total')])
            ->from($db->quoteName(self::TABLE))
            ->group($db->quoteName('vote'));

        if ($articleId) {
            $query->where($db->quoteName('content_id') . ' = :id')
                ->bind(':id', $articleId, ParameterType::INTEGER);
        }

        $counts = ['yes' => 0, 'no' => 0];

        foreach ($db->setQuery($query)->loadObjectList() as $row) {
            $counts[(int) $row->vote === 1 ? 'yes' : 'no'] = (int) $row->total;
        }

        return $counts;
    }

    /**
     * Record a vote. Voting again changes the earlier answer.
     */
    public function saveVote(int $articleId, string $visitorHash, bool $helpful): void
    {
        if ($this->updateVote($articleId, $visitorHash, $helpful)) {
            return;
        }

        $db      = $this->db;
        $vote    = (int) $helpful;
        $created = Factory::getDate()->toSql();

        $query = $db->createQuery()
            ->insert($db->quoteName(self::TABLE))
            ->columns($db->quoteName(['content_id', 'visitor_hash', 'vote', 'created']))
            ->values(':id, :hash, :vote, :created')
            ->bind(':id', $articleId, ParameterType::INTEGER)
            ->bind(':hash', $visitorHash)
            ->bind(':vote', $vote, ParameterType::INTEGER)
            ->bind(':created', $created);

        try {
            $db->setQuery($query)->execute();
        } catch (\RuntimeException $e) {
            // Two requests at once: the unique key rejected the second insert.
            if (!$this->updateVote($articleId, $visitorHash, $helpful)) {
                throw $e;
            }
        }
    }

    public function deleteForArticle(int $articleId): void
    {
        $db    = $this->db;
        $query = $db->createQuery()
            ->delete($db->quoteName(self::TABLE))
            ->where($db->quoteName('content_id') . ' = :id')
            ->bind(':id', $articleId, ParameterType::INTEGER);

        $db->setQuery($query)->execute();
    }

    /**
     * Update an existing vote. Returns false when there is none.
     * The row is looked up first because MySQL reports zero affected rows when
     * the new value equals the old one.
     */
    private function updateVote(int $articleId, string $visitorHash, bool $helpful): bool
    {
        $db    = $this->db;
        $query = $db->createQuery()
            ->select($db->quoteName('id'))
            ->from($db->quoteName(self::TABLE))
            ->where($db->quoteName('content_id') . ' = :id')
            ->where($db->quoteName('visitor_hash') . ' = :hash')
            ->bind(':id', $articleId, ParameterType::INTEGER)
            ->bind(':hash', $visitorHash);

        $rowId = (int) $db->setQuery($query)->loadResult();

        if (!$rowId) {
            return false;
        }

        $vote  = (int) $helpful;
        $query = $db->createQuery()
            ->update($db->quoteName(self::TABLE))
            ->set($db->quoteName('vote') . ' = :vote')
            ->where($db->quoteName('id') . ' = :rowId')
            ->bind(':vote', $vote, ParameterType::INTEGER)
            ->bind(':rowId', $rowId, ParameterType::INTEGER);

        $db->setQuery($query)->execute();

        return true;
    }
}
