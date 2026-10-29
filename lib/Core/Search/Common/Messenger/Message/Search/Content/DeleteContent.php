<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\Content;

final class DeleteContent
{
    public int $contentId;
    /**
     * @var int[]
     */
    public array $locationIds;
    public ?int $mainLocationParentLocationId;
    /**
     * @param int[] $locationIds
     */
    public function __construct(int $contentId, array $locationIds, ?int $mainLocationParentLocationId)
    {
        /**
         * @readonly
         */
        $this->contentId = $contentId;
        /**
         * @readonly
         */
        $this->locationIds = $locationIds;
        /**
         * @readonly
         */
        $this->mainLocationParentLocationId = $mainLocationParentLocationId;
    }
}
