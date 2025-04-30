<?php

declare(strict_types=1);

namespace App\Tests\Unit\Notification\Application\Service;

use App\Notification\Application\Event\ResourceDeliveredEvent;
use App\Notification\Application\Service\NotificationService;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Ramsey\Uuid\UuidFactory;

class NotificationServiceTest extends TestCase
{
    private EventDispatcherInterface|MockObject $dispatcherMock;
    private NotificationService $subject;
    private UuidFactory $uuidGenerator;

    protected function setUp(): void
    {
        $this->dispatcherMock = $this->createMock(EventDispatcherInterface::class);
        $this->subject = new NotificationService($this->dispatcherMock);
        $this->uuidGenerator = new UuidFactory();
    }

    public function testDelivered()
    {
        $uuid = $this->uuidGenerator->uuid4();
        $this->dispatcherMock
            ->expects(self::once())->method('dispatch')
            ->with(self::isInstanceOf(ResourceDeliveredEvent::class));

        $this->subject->delivered($uuid->toString());
    }

}
