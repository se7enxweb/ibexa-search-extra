<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\PageIndexing;

use Ibexa\Contracts\Core\Persistence\Content\ContentInfo;
use Netgen\IbexaSearchExtra\Core\Search\Common\PageIndexing\Exception\PageUnavailableException;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class TextResolver
{
    private UrlResolver $urlResolver;
    private SourceFetcher $sourceFetcher;
    private TextExtractor $textExtractor;
    private ?LoggerInterface $logger = null;
    /** @var array<int, array<string, array<string, array<int, string>|string>>> */
    private array $cache = [];

    public function __construct(
        UrlResolver $urlResolver,
        SourceFetcher $sourceFetcher,
        TextExtractor $textExtractor,
        ?LoggerInterface $logger = null
    )
    {
        /**
         * @readonly
         */
        $this->urlResolver = $urlResolver;
        /**
         * @readonly
         */
        $this->sourceFetcher = $sourceFetcher;
        /**
         * @readonly
         */
        $this->textExtractor = $textExtractor;
        /**
         * @readonly
         */
        $this->logger = $logger;
        $this->logger = $logger ?? new NullLogger();
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function resolveText(ContentInfo $contentInfo, string $languageCode): array
    {
        $contentId = $contentInfo->id;

        if (isset($this->cache[$contentId][$languageCode])) {
            return $this->cache[$contentId][$languageCode];
        }

        try {
            $url = $this->urlResolver->resolveUrl($contentInfo, $languageCode);
            $source = $this->sourceFetcher->fetchSource($url);
        } catch (PageUnavailableException $e) {
            $this->logger->error($e->getMessage());

            return [];
        }

        $textArray = $this->textExtractor->extractText($source, $contentInfo, $languageCode);

        $this->cache[$contentId][$languageCode] = $textArray;

        return $textArray;
    }
}
