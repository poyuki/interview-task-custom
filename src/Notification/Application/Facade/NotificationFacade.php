<?php

declare(strict_types=1);

namespace App\Notification\Application\Facade;

use App\Notification\Application\Contract\Driver\DriverInterface;
use App\Notification\Domain\Api\NotificationFacadeInterface;
use App\Notification\Domain\Dto\NotificationData;

readonly class NotificationFacade implements NotificationFacadeInterface
{
    public function __construct(private DriverInterface $driver)
    {
    }

    public function notify(NotificationData $notificationData): void
    {
        $this->driver->send(
            $notificationData->toEmail,
            $notificationData->subject,
            $notificationData->message,
            $notificationData->resourceId->toString()
        );
    }
}
