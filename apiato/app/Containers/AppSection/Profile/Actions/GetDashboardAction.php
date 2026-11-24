<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Data\DTOs\DashboardStats;
use App\Containers\AppSection\Project\Tasks\CountProjectsTask;
use App\Containers\AppSection\Blog\Tasks\CountPublishedPostsTask;
use App\Containers\AppSection\Contact\Tasks\CountUnreadMessagesTask;
use App\Ship\Parents\Actions\Action;

final class GetDashboardAction extends Action
{
    public function __construct(
        private readonly CountProjectsTask $projects,
        private readonly CountPublishedPostsTask $posts,
        private readonly CountUnreadMessagesTask $messages,
    ) {
    }

    public function run(): DashboardStats
    {
        return new DashboardStats($this->projects->run() + [
            'published_posts' => $this->posts->run(),
            'unread_messages' => $this->messages->run(),
        ]);
    }
}
