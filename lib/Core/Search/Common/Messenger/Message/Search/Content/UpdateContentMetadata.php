<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Content;

final class UpdateContentMetadata
{
    public function __construct(
        /**
         * @readonly
         */
        public int $contentId,
    ) {}
}
