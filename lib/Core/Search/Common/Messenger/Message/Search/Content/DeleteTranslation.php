<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Content;

final class DeleteTranslation
{
    public int $contentId;
    public string $languageCode;
    public function __construct(int $contentId, string $languageCode)
    {
        /**
         * @readonly
         */
        $this->contentId = $contentId;
        /**
         * @readonly
         */
        $this->languageCode = $languageCode;
    }
}
