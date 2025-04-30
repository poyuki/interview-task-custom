<?php
declare(strict_types=1);

namespace App\Tests\Unit\Notification\Application\Facade;

use App\Notification\Application\Contract\Driver\DriverInterface;
use App\Notification\Application\Facade\NotificationFacade;
use App\Notification\Domain\Dto\NotificationData;
use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\UuidFactory;

class NotificationFacadeTest extends TestCase
{
    private NotificationFacade $subject;
    private DriverInterface&MockObject $driverMock;
    private Generator $faker;
    private UuidFactory $uuidGenerator;

    protected function setUp(): void
    {
        $this->driverMock = $this->createMock(DriverInterface::class);
        $this->subject = new NotificationFacade($this->driverMock);
        $this->faker = Factory::create();
        $this->uuidGenerator = new UuidFactory();
    }

    public function testNotify()
    {
        $uuid = $this->uuidGenerator->uuid4();
        $email = $this->faker->email();
        $subject = $this->faker->sentence();
        $message = $this->faker->paragraph();
        $this->driverMock
            ->expects(self::once())
            ->method('send')
            ->with($email, $subject, $message, $uuid->toString());

        $this->subject->notify(new NotificationData($uuid, $email, $subject, $message));
    }
}
