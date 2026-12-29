<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Tests\Unit\Core\Search\Legacy\Query\Common\CriterionHandler;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Ibexa\Contracts\Core\Persistence\Content\Language\Handler as LanguageHandler;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion\Operator;
use Ibexa\Core\Persistence\Doctrine\JoinedTablesTracker;
use Ibexa\Core\Persistence\Legacy\Content\Gateway;
use Ibexa\Core\Search\Legacy\Content\Common\Gateway\CriteriaConverter;
use Ibexa\Core\Search\Legacy\Content\Common\Gateway\CriterionHandler;
use Netgen\IbexaSearchExtra\API\Values\Content\Query\Criterion\ContentName as ContentNameCriterion;
use Netgen\IbexaSearchExtra\Core\Search\Legacy\Query\Common\CriterionHandler\ContentName;
use PHPUnit\Framework\TestCase;

/**
 * "%", "_" and a backslash in a searched text stand for themselves, only "*" is a wildcard.
 *
 * Runs on SQLite, which knows no escape character unless the condition names one.
 *
 * @internal
 */
final class SearchedTextWithWildcardsTest extends TestCase
{
    private const TEXTS = [
        1 => '100% cotton',
        2 => '100x cotton',
        3 => 'web_admin',
        4 => 'webxadmin',
        5 => 'c:\temp',
        6 => 'c:xtemp',
        7 => 'hello!',
        8 => 'hello',
    ];

    private Connection $connection;

    protected function setUp(): void
    {
        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $this->connection->executeStatement(
            'CREATE TABLE test_content (id INTEGER, initial_language_id INTEGER, language_mask INTEGER)',
        );
        $this->connection->executeStatement(
            'CREATE TABLE ' . Gateway::CONTENT_NAME_TABLE . ' (contentobject_id INTEGER, language_id INTEGER, name VARCHAR(255))',
        );
        foreach (self::TEXTS as $id => $text) {
            $this->connection->insert('test_content', ['id' => $id, 'initial_language_id' => 2, 'language_mask' => 2]);
            $this->connection->insert(
                Gateway::CONTENT_NAME_TABLE,
                ['contentobject_id' => $id, 'language_id' => 2, 'name' => $text],
            );
        }
    }

    /**
     * @dataProvider provideSearchedTexts
     */
    public function testContentName(string $text, array $expectedIds): void
    {
        self::assertSame(
            $expectedIds,
            $this->find(
                new ContentName($this->connection, $this->createMock(LanguageHandler::class), new JoinedTablesTracker()),
                new ContentNameCriterion(Operator::LIKE, $text),
            ),
        );
    }

    public static function provideSearchedTexts(): iterable
    {
        yield 'percent sign' => ['100%*', [1]];
        yield 'underscore' => ['web_admin', [3]];
        yield 'backslash' => ['c:\*', [5]];
        yield 'the escape character' => ['*!', [7]];
        yield 'nothing to escape' => ['web*', [3, 4]];
    }

    private function find(CriterionHandler $handler, Criterion $criterion): array
    {
        $query = $this->connection->createQueryBuilder();
        $query->select('c.id')->from('test_content', 'c')->orderBy('c.id')->where(
            $handler->handle($this->createMock(CriteriaConverter::class), $query, $criterion, []),
        );

        return array_map(
            'intval',
            $this->connection->fetchFirstColumn(
                $query->getSQL(),
                $query->getParameters(),
                $query->getParameterTypes(),
            ),
        );
    }
}
