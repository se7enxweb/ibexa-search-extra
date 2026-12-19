<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Tests\Kernel;

use Ibexa\Contracts\Core\Repository\SearchService;
use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\Core\Repository\Values\Content\Search\SearchHit as KernelSearchHit;
use Ibexa\Contracts\Core\Repository\Values\Content\Search\SearchResult as KernelSearchResult;
use Ibexa\Tests\Integration\Core\Repository\SearchServiceTest as KernelSearchServiceTest;
use Netgen\IbexaSearchExtra\API\Values\Content\Search\SearchHit;
use Netgen\IbexaSearchExtra\API\Values\Content\Search\SearchResult;
use function is_callable;

class SearchServiceTest extends KernelSearchServiceTest
{
    /**
     * Overrides the core test, which corrects "Contatc Us" to "Contact Us" (content 58).
     *
     * The 4.6 core test data swapped the IDs of eng-GB and eng-US (IBX-12704), so content 58 now
     * exists in eng-US only and no longer matches the eng-GB query. "Common INI settings" (content 52)
     * is the item that exists in eng-GB only now.
     */
    public function testSpellcheckWithIncorrectQuery(): void
    {
        $searchService = $this->getRepository()->getSearchService();

        if (!$searchService->supports(SearchService::CAPABILITY_SPELLCHECK)) {
            self::markTestSkipped("Search engine doesn't support spellchecking");
        }

        $query = new Query();
        // Search phrase with typo: "Commn INI settings" instead of "Common INI settings":
        $query->spellcheck = new Query\Spellcheck('Commn INI settings');

        $results = $searchService->findContent($query);

        self::assertNotNull($results->spellcheck);
        self::assertTrue($results->spellcheck->isIncorrect());
        self::assertEqualsIgnoringCase('Common INI settings', $results->spellcheck->getQuery());
    }

    protected function assertQueryFixture(
        Query $query,
        string $fixtureFilePath,
        ?callable $closure = null,
        bool $ignoreScore = true,
        bool $info = false,
        bool $id = true
    ): void {
        $newClosure = function (&$data) use ($closure) {
            if ($data instanceof SearchResult) {
                $data = $this->mapToKernelSearchResult($data);
            }

            if (is_callable($closure)) {
                $closure($data);
            }
        };

        parent::assertQueryFixture($query, $fixtureFilePath, $newClosure, $ignoreScore, $info, $id);
    }

    private function mapToKernelSearchResult(SearchResult $data): KernelSearchResult
    {
        $kernelSearchHits = [];

        /** @var \Netgen\IbexaSearchExtra\API\Values\Content\Search\SearchHit $searchHit */
        foreach ($data->searchHits as $searchHit) {
            $kernelSearchHits[] = $this->mapToKernelSearchHit($searchHit);
        }

        return new KernelSearchResult([
            'facets' => $data->facets,
            'searchHits' => $kernelSearchHits,
            'spellSuggestion' => $data->spellSuggestion,
            'time' => $data->time,
            'timedOut' => $data->timedOut,
            'maxScore' => $data->maxScore,
            'totalCount' => $data->totalCount,
        ]);
    }

    private function mapToKernelSearchHit(SearchHit $searchHit): KernelSearchHit
    {
        return new KernelSearchHit([
            'valueObject' => $searchHit->valueObject,
            'score' => $searchHit->score,
            'index' => $searchHit->index,
            'matchedTranslation' => $searchHit->matchedTranslation,
            'highlight' => $searchHit->highlight,
        ]);
    }
}
