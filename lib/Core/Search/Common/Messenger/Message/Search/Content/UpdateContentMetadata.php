<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Content;

final class UpdateContentMetadata
{
    public int $contentId;
    public function __construct(int $contentId)
    {
        /**
         * @readonly
         */
        $this->contentId = $contentId;
    }
}
