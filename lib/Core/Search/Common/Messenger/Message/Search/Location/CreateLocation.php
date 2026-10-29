<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class CreateLocation
{
    public int $locationId;
    public int $contentId;
    public function __construct(int $locationId, int $contentId)
    {
        /**
         * @readonly
         */
        $this->locationId = $locationId;
        /**
         * @readonly
         */
        $this->contentId = $contentId;
    }
}
