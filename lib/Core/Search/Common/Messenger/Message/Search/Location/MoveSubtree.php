<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class MoveSubtree
{
    public int $locationId;
    public int $oldParentLocationId;
    public int $newParentLocationId;
    public function __construct(int $locationId, int $oldParentLocationId, int $newParentLocationId)
    {
        /**
         * @readonly
         */
        $this->locationId = $locationId;
        /**
         * @readonly
         */
        $this->oldParentLocationId = $oldParentLocationId;
        /**
         * @readonly
         */
        $this->newParentLocationId = $newParentLocationId;
    }
}
