<?php

declare(strict_types=1);

namespace App\Notification\Application\Event;

readonly class ResourceDeliveredEvent
{

    public function __construct(public string $referenceId)
    {
    }
}
