<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\MessageHandler\Search\Location;

use Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location\AssignSectionToSubtree;
use Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\MessageHandler\Search\SubtreeIndexer;

final class AssignSectionToSubtreeHandler
{
    private SubtreeIndexer $subtreeIndexer;
    public function __construct(SubtreeIndexer $subtreeIndexer)
    {
        /**
         * @readonly
         */
        $this->subtreeIndexer = $subtreeIndexer;
    }

    public function __invoke(AssignSectionToSubtree $message): void
    {
        $this->subtreeIndexer->indexSubtree($message->locationId);
    }
}
