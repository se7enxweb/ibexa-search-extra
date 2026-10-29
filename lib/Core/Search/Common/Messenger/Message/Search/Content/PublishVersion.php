<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Content;

final class PublishVersion
{
    public int $contentId;
    public int $versionNo;
    public function __construct(int $contentId, int $versionNo)
    {
        /**
         * @readonly
         */
        $this->contentId = $contentId;
        /**
         * @readonly
         */
        $this->versionNo = $versionNo;
    }
}
