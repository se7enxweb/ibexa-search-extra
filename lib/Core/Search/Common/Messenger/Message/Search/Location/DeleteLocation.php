<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class DeleteLocation
{
    public function __construct(
        /**
         * @readonly
         */
        public int $locationId,
        /**
         * @readonly
         */
        public int $parentLocationId,
        /**
         * @readonly
         */
        public int $contentId,
    ) {}
}
