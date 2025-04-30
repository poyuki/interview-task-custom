<?php

declare(strict_types=1);

namespace App\Notification\Application\Service;

use App\Notification\Application\Event\ResourceDeliveredEvent;
use Psr\EventDispatcher\EventDispatcherInterface;

readonly class NotificationService
{
    public function __construct(private EventDispatcherInterface $eventDispatcher)
    {
    }

    public function delivered(string $referenceId): void
    {
        $this->eventDispatcher->dispatch(new ResourceDeliveredEvent($referenceId));
    }
}
