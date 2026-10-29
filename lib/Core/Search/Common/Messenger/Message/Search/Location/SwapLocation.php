<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class SwapLocation
{
    public function __construct(
        /**
         * @readonly
         */
        public int $location1Id,
        /**
         * @readonly
         */
        public int $content1Id,
        /**
         * @readonly
         */
        public int $location2Id,
        /**
         * @readonly
         */
        public int $content2Id,
    ) {}
}
