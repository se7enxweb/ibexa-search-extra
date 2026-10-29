<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Trash;

final class Trash
{
    public int $locationId;
    public int $parentLocationId;
    public int $contentId;
    public bool $isContentDeleted;
    public function __construct(int $locationId, int $parentLocationId, int $contentId, bool $isContentDeleted)
    {
        /**
         * @readonly
         */
        $this->locationId = $locationId;
        /**
         * @readonly
         */
        $this->parentLocationId = $parentLocationId;
        /**
         * @readonly
         */
        $this->contentId = $contentId;
        /**
         * @readonly
         */
        $this->isContentDeleted = $isContentDeleted;
    }
}
