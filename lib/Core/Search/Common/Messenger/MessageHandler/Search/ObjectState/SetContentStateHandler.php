<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\MessageHandler\Search\ObjectState;

use Ibexa\Contracts\Core\Persistence\Content\Handler as ContentHandler;
use Ibexa\Contracts\Core\Persistence\Content\Location\Handler as LocationHandler;
use Ibexa\Contracts\Core\Repository\Exceptions\NotFoundException;
use Ibexa\Contracts\Core\Search\Handler as SearchHandler;
use Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\ObjectState\SetContentState;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

use function sprintf;

final class SetContentStateHandler
{
    private ContentHandler $contentHandler;
    private LocationHandler $locationHandler;
    private SearchHandler $searchHandler;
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

    public function __invoke(SetContentState $message): void
    {
        try {
            $content = $this->contentHandler->load(
                $message->contentId,
                $this->contentHandler->loadContentInfo($message->contentId)->currentVersionNo,
            );
        } catch (NotFoundException $exception) {
            $this->logger->info(
                sprintf(
                    '%s: Content #%d is gone, aborting',
                    get_class($this),
                    $message->contentId,
                ),
            );

            return;
        }

        $this->searchHandler->indexContent($content);

        $locations = $this->locationHandler->loadLocationsByContent(
            $message->contentId,
        );

        foreach ($locations as $location) {
            $this->searchHandler->indexLocation($location);
        }
    }
}
