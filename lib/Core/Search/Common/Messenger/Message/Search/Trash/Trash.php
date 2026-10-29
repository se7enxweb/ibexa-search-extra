<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Trash;

final class Trash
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
        /**
         * @readonly
         */
        public bool $isContentDeleted,
    ) {}
}
