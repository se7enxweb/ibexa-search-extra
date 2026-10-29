<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Location;

final class SwapLocation
{
    public int $location1Id;
    public int $content1Id;
    public int $location2Id;
    public int $content2Id;
    public function __construct(int $location1Id, int $content1Id, int $location2Id, int $content2Id)
    {
        /**
         * @readonly
         */
        $this->location1Id = $location1Id;
        /**
         * @readonly
         */
        $this->content1Id = $content1Id;
        /**
         * @readonly
         */
        $this->location2Id = $location2Id;
        /**
         * @readonly
         */
        $this->content2Id = $content2Id;
    }
}
