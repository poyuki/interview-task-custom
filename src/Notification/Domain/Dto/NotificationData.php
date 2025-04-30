<?php

declare(strict_types=1);

namespace App\Notification\Domain\Dto;

use Ramsey\Uuid\UuidInterface;

class NotificationData
{
    public function __construct(
        public UuidInterface $resourceId,
        public string $toEmail,
        public string $subject,
        public string $message,
    ) {}
}
