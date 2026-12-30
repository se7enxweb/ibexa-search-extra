<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\MongoDb;

use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\SortClause;
use Ibexa\Core\Persistence\Legacy\Content\Gateway as ContentGateway;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\Context;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\FieldLanguages;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\SortClauseHandler as SortClauseHandlerInterface;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\SortKey;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\SortClause\ContentName;

use function array_column;
use function array_map;
use function array_unique;
use function array_values;

/**
 * Sorts by the name in the matched translation. The search calls it inside of one Storage::readAtOnce().
 */
final class SortClauseHandler implements SortClauseHandlerInterface
{
    public function __construct(
        private readonly FieldLanguages $languages,
    ) {}

    public function getSortKey(SortClause $sortClause, Context $context): ?SortKey
    {
        if (!$sortClause instanceof ContentName || $context->getTarget()->isFiltering()) {
            return null;
        }

        return SortKey::values(
            [$sortClause->direction === Query::SORT_ASC ? 1 : -1],
            function (array $contentIds) use ($context): array {
                $names = $this->loadNames($contentIds, $context);

                return array_map(static fn (int $id): array => [$names[$id] ?? null], $contentIds);
            },
        );
    }

    /**
     * @param int[] $contentIds
     *
     * @return array<int, string|null>
     */
    private function loadNames(array $contentIds, Context $context): array
    {
        $ids = ['ids' => array_values(array_unique($contentIds))];
        $contents = array_column(
            $context->getStorage()->findColumns(
                ContentGateway::CONTENT_ITEM_TABLE,
                ['id', 'current_version', 'language_mask', 'initial_language_id'],
                ['id' => $ids],
            ),
            null,
            'id',
        );
        $rows = $context->getStorage()->findColumns(
            ContentGateway::CONTENT_NAME_TABLE,
            ['contentobject_id', 'content_version', 'language_id', 'name'],
            ['contentobject_id' => $ids],
        );
        $names = [];

        foreach ($rows as $row) {
            $content = $contents[$row['contentobject_id']] ?? null;

            if (
                $content !== null
                && $content['current_version'] === $row['content_version']
                && $this->languages->isWanted($content, $row['language_id'], $context->getLanguageSettings())
            ) {
                $names[$content['id']] = $row['name'];
            }
        }

        return $names;
    }
}
