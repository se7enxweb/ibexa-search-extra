<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Content;

final class HideContent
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
