<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\User;

final class DeleteUserGroup
{
    /**
     * @param int[] $locationIds
     */
    public function __construct(
        /**
         * @readonly
         */
        public int $contentId,
        /**
         * @readonly
         */
        public array $locationIds,
        /**
         * @readonly
         */
        public ?int $mainLocationParentLocationId,
    ) {}
}
