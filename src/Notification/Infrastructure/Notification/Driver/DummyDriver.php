<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Notification\Driver;

use App\Notification\Application\Contract\Driver\DriverInterface;
use Psr\Log\LoggerInterface;

class DummyDriver implements DriverInterface
{

    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function send(string $toEmail, string $subject, string $message, string $reference): bool
    {
        $this->logger->info('notification', [
            'toEmail' => $toEmail,
            'subject' => $subject,
            'message' => $message,
            'reference' => $reference,
        ]);
        return true;
    }
}
