<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class DeleteLocation
{
    public int $locationId;
    public int $parentLocationId;
    public int $contentId;
    public function __construct(int $locationId, int $parentLocationId, int $contentId)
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
    }
}
