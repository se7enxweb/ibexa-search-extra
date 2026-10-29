<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class UnhideLocation
{
    public int $locationId;
    public function __construct(int $locationId)
    {
        /**
         * @readonly
         */
        $this->locationId = $locationId;
    }
}
