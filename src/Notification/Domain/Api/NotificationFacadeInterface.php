<?php

declare(strict_types=1);

namespace App\Notification\Domain\Api;

use App\Notification\Domain\Dto\NotificationData;

interface NotificationFacadeInterface
{
    public function notify(NotificationData $notificationData): void;
}
