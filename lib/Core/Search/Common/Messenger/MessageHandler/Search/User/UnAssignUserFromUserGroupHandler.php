<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\MessageHandler\Search\User;

use Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\Message\Search\User\UnAssignUserFromUserGroup;
use Netgen\IbexaSearchExtra\Core\Search\Common\Messenger\MessageHandler\Search\UserContentWithLocationIndexer;

final class UnAssignUserFromUserGroupHandler
{
    private UserContentWithLocationIndexer $userContentWithLocationIndexer;
    public function __construct(UserContentWithLocationIndexer $userContentWithLocationIndexer)
    {
        /**
         * @readonly
         */
        $this->userContentWithLocationIndexer = $userContentWithLocationIndexer;
    }

    public function __invoke(UnAssignUserFromUserGroup $message): void
    {
        $this->userContentWithLocationIndexer->indexUserContentWithLocation(
            $message->contentId,
        );
    }
}
