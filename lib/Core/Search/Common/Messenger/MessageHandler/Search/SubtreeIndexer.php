<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\MessageHandler\Search;

use Ibexa\Contracts\Core\Persistence\Content\Handler as ContentHandler;
use Ibexa\Contracts\Core\Persistence\Content\Location\Handler as LocationHandler;
use Ibexa\Contracts\Core\Repository\Exceptions\NotFoundException;
use Ibexa\Contracts\Core\Search\Handler as SearchHandler;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

use function array_values;
use function sprintf;

final class SubtreeIndexer
{
    private ContentHandler $contentHandler;
    private LocationHandler $locationHandler;
    protected SearchHandler $searchHandler;
    private ?LoggerInterface $logger = null;
    public function __construct(
        ContentHandler $contentHandler,
        LocationHandler $locationHandler,
        SearchHandler $searchHandler,
        ?LoggerInterface $logger = null
    )
    {
        /**
         * @readonly
         */
        $this->contentHandler = $contentHandler;
        /**
         * @readonly
         */
        $this->locationHandler = $locationHandler;
        /**
         * @readonly
         */
        $this->searchHandler = $searchHandler;
        /**
         * @readonly
         */
        $this->logger = $logger;
        $this->logger = $logger ?? new NullLogger();
    }

    public function indexSubtree(int $locationId): void
    {
        try {
            $subtreeIds = $this->locationHandler->loadSubtreeIds($locationId);
        } catch (NotFoundException $exception) {
            $this->logger->info(
                sprintf(
                    '%s: Location #%d is gone, aborting',
                    get_class($this),
                    $locationId,
                ),
            );

            return;
        }

        $subtreeContentIds = array_values($subtreeIds);
        $contentInfoList = $this->contentHandler->loadContentInfoList($subtreeContentIds);
        $processedContentIdSet = [];

        foreach ($subtreeIds as $subtreeLocationId => $contentId) {
            try {
                $location = $this->locationHandler->load($subtreeLocationId);
                $this->searchHandler->indexLocation($location);
            } catch (NotFoundException $exception) {
                $this->logger->info(
                    sprintf(
                        '%s: Subtree Location #%d is gone, continuing',
                        get_class($this),
                        $subtreeLocationId,
                    ),
                );
            }

            if (isset($processedContentIdSet[$contentId])) {
                continue;
            }

            // Content could be found in multiple Locations of the subtree,
            // but we need to (re)index it only once
            $processedContentIdSet[$contentId] = true;

            if (!isset($contentInfoList[$contentId])) {
                $this->logger->info(
                    sprintf(
                        '%s: Subtree Location Content #%d is gone, continuing',
                        get_class($this),
                        $contentId,
                    ),
                );

                continue;
            }

            try {
                $content = $this->contentHandler->load(
                    $contentId,
                    $contentInfoList[$contentId]->currentVersionNo,
                );
                $this->searchHandler->indexContent($content);
            } catch (NotFoundException $exception) {
                $this->logger->info(
                    sprintf(
                        '%s: Subtree Location Content #%d in version %d is gone, continuing',
                        get_class($this),
                        $contentId,
                        $contentInfoList[$contentId]->currentVersionNo,
                    ),
                );
            }
        }
    }
}
