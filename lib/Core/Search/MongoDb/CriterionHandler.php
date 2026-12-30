<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\MongoDb;

use Ibexa\Contracts\Core\Persistence\Content\ObjectState\Handler as ObjectStateHandler;
use Ibexa\Contracts\Core\Persistence\Content\Section\Handler as SectionHandler;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\CriterionInterface;
use Ibexa\Core\Persistence\Legacy\Content\Gateway as ContentGateway;
use Ibexa\Core\Persistence\Legacy\Content\Location\Gateway as LocationGateway;
use Ibexa\Core\Persistence\Legacy\Content\ObjectState\Gateway as ObjectStateGateway;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\Condition;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\Context;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\CriteriaConverter;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\CriterionHandler as CriterionHandlerInterface;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\FieldLanguages;
use Ibexa\Core\Persistence\Legacy\MongoDb\Search\Target;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\ContentId;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\ContentName;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\LocationId;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\LocationQuery;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\ObjectStateIdentifier;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\SectionIdentifier;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\Visible;
use RuntimeException;

use function array_column;
use function array_unique;
use function array_values;
use function explode;
use function sprintf;

/**
 * Translates the criteria of this package for MongoDB. The search calls it inside of one Storage::readAtOnce().
 */
final class CriterionHandler implements CriterionHandlerInterface
{
    private const array COMPARISONS = [
        Operator::GT => 'gt',
        Operator::GTE => 'gte',
        Operator::LT => 'lt',
        Operator::LTE => 'lte',
    ];

    public function __construct(
        private readonly SectionHandler $sectionHandler,
        private readonly ObjectStateHandler $objectStateHandler,
        private readonly FieldLanguages $languages,
        private readonly CriteriaConverter $criteriaConverter,
    ) {}

    public function getCondition(CriterionInterface $criterion, Context $context): ?Condition
    {
        if ($context->getTarget()->isFiltering()) {
            // The filters of the repository do not know these criteria on SQL either
            return null;
        }

        return match (true) {
            $criterion instanceof ContentId => new Condition(
                ['id' => $this->compare($criterion->operator, (array) $criterion->value)],
            ),
            $criterion instanceof LocationId => $context->getLocationCondition(
                ['node_id' => $this->compare($criterion->operator, (array) $criterion->value)],
            ),
            $criterion instanceof ContentName => $this->getNameCondition($criterion, $context),
            $criterion instanceof LocationQuery => $context->getTarget()->isContent()
                ? $this->getLocationQueryCondition($criterion, $context)
                : null,
            $criterion instanceof ObjectStateIdentifier => $this->getStateCondition($criterion, $context),
            $criterion instanceof SectionIdentifier => $this->getSectionCondition($criterion),
            $criterion instanceof Visible => $this->getVisibilityCondition($criterion, $context),
            default => null,
        };
    }

    /**
     * @param array<int, mixed> $values
     *
     * @return array<string, mixed>
     */
    private function compare(string $operator, array $values): array
    {
        $values = array_values($values);

        return match (true) {
            $operator === Operator::EQ, $operator === Operator::IN => ['in' => $values],
            $operator === Operator::BETWEEN => ['gte' => $values[0], 'lte' => $values[1]],
            // The same characters as in SQL: only "*" stands for others
            $operator === Operator::LIKE => ['likeText' => explode('*', (string) $values[0])],
            isset(self::COMPARISONS[$operator]) => [self::COMPARISONS[$operator] => $values[0]],
            default => throw new RuntimeException(sprintf('Unknown operator "%s"', $operator)),
        };
    }

    private function getNameCondition(ContentName $criterion, Context $context): Condition
    {
        $names = $context->findRows(
            ContentGateway::CONTENT_NAME_TABLE,
            ['contentobject_id', 'language_id'],
            ['name' => $this->compare($criterion->operator, (array) $criterion->value)],
            'contentobject_id',
        );

        if ($names === null) {
            return Condition::unknown();
        }

        $contents = array_column(
            $context->getStorage()->findColumns(
                ContentGateway::CONTENT_ITEM_TABLE,
                ['id', 'language_mask', 'initial_language_id'],
                ['id' => ['ids' => array_values(array_unique(array_column($names, 'contentobject_id')))]],
            ),
            null,
            'id',
        );

        $ids = [];

        foreach ($names as $name) {
            $content = $contents[$name['contentobject_id']] ?? null;

            if (
                $content !== null
                && $this->languages->isWanted($content, $name['language_id'], $context->getLanguageSettings())
            ) {
                $ids[$content['id']] = $content['id'];
            }
        }

        return Condition::contentIn(array_values($ids));
    }

    /**
     * One and the same location has to match everything, as in SQL without regard to languages.
     */
    private function getLocationQueryCondition(LocationQuery $criterion, Context $context): Condition
    {
        /** @var \Ibexa\Contracts\Core\Repository\Values\Content\Query\CriterionInterface $filter */
        $filter = $criterion->value;
        $locationContext = new Context($context->getStorage(), Target::location(), []);
        $condition = $this->criteriaConverter->toLocation(
            $this->criteriaConverter->getCondition($filter, $locationContext),
            $locationContext,
        );

        return Condition::contentIn(
            $context->findIds(
                LocationGateway::CONTENT_TREE_TABLE,
                'contentobject_id',
                $condition->getLocation(),
                'contentobject_id',
            ),
        );
    }

    private function getStateCondition(ObjectStateIdentifier $criterion, Context $context): Condition
    {
        $groupId = $this->objectStateHandler->loadGroupByIdentifier($criterion->target)->id;
        $stateId = $this->objectStateHandler->loadByIdentifier(((array) $criterion->value)[0], $groupId)->id;

        return Condition::contentIn(
            $context->findIds(
                ObjectStateGateway::OBJECT_STATE_LINK_TABLE,
                'contentobject_id',
                ['contentobject_state_id' => $stateId],
                'contentobject_id',
            ),
        );
    }

    private function getSectionCondition(SectionIdentifier $criterion): Condition
    {
        $ids = [];

        foreach ((array) $criterion->value as $identifier) {
            $ids[] = $this->sectionHandler->loadByIdentifier($identifier)->id;
        }

        return new Condition(['section_id' => ['in' => $ids]]);
    }

    private function getVisibilityCondition(Visible $criterion, Context $context): Condition
    {
        $isVisible = (bool) ((array) $criterion->value)[0];

        if ($context->getTarget()->isContent()) {
            return new Condition(['is_hidden' => $isVisible ? 0 : 1]);
        }

        if ($isVisible) {
            return new Condition(['is_hidden' => 0], ['is_hidden' => 0, 'is_invisible' => 0]);
        }

        $hiddenIds = $context->findIds(ContentGateway::CONTENT_ITEM_TABLE, 'id', ['is_hidden' => 1], 'id');

        if ($hiddenIds === null) {
            return Condition::unknown();
        }

        return new Condition(
            [],
            ['or' => [
                ['is_hidden' => 1],
                ['is_invisible' => 1],
                ['contentobject_id' => ['ids' => $hiddenIds]],
            ]],
        );
    }
}
