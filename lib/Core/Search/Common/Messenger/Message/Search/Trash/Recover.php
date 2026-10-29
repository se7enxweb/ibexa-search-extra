<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Trash;

final class Recover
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
