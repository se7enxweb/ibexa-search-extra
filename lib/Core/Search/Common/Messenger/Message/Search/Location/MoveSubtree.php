<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class MoveSubtree
{
    public function __construct(
        /**
         * @readonly
         */
        public int $locationId,
        /**
         * @readonly
         */
        public int $oldParentLocationId,
        /**
         * @readonly
         */
        public int $newParentLocationId,
    ) {}
}
