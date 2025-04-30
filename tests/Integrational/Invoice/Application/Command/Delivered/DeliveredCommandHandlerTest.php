<?php

declare(strict_types=1);

namespace App\Tests\Integrational\Invoice\Application\Command\Delivered;

use App\Invoice\Application\Command\Delivered\DeliveredCommand;
use App\Invoice\Application\Command\Delivered\DeliveredCommandHandler;
use App\Invoice\Application\Exception\InvoiceDeliveryException;
use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Domain\Model\Enum\Status;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use App\Notification\Domain\Api\NotificationFacadeInterface;
use App\Notification\Domain\Api\TemplateBuilderInterface;
use App\Tests\Integrational\Invoice\DataFixture\InvoiceFixture;
use App\Tests\Integrational\Invoice\DataFixture\Trait\FixtureTrait;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\MockObject\MockObject;
use Ramsey\Uuid\UuidFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class DeliveredCommandHandlerTest extends KernelTestCase
{
    use FixtureTrait;

    private InvoiceRepositoryInterface $repository;
    private NotificationFacadeInterface|MockObject $notificationFacadeMock;
    private TemplateBuilderInterface|MockObject $templateBuilderMock;
    private UuidFactory $uuidGenerator;
    private Generator $faker;
    private DeliveredCommandHandler $subject;

    protected function setUp(): void
    {
        $this->uuidGenerator = new UuidFactory();
        $this->faker = Factory::create();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->repository = self::getContainer()->get(InvoiceRepositoryInterface::class);
        $this->notificationFacadeMock = self::createMock(NotificationFacadeInterface::class);
        $this->templateBuilderMock = self::createMock(TemplateBuilderInterface::class);
        $this->subject = new DeliveredCommandHandler(
            $this->repository,
        );
    }

    public function testDeliveredWithNotFoundFailure(): void
    {
        $this->expectException(NotFoundException::class);

        $this->subject->__invoke(new DeliveredCommand($this->uuidGenerator->uuid4()->toString()));
    }

    public function testDeliveredWithSuccess(): void
    {
        $customerName = $this->faker->name();
        $customerEmail = $this->faker->email();
        $invoiceStatus = Status::Sending;
        $productLine1 = [
            'name' => $this->faker->word(),
            'quantity' => 1,
            'price' => 1
        ];
        $productLine2 = [
            'name' => $this->faker->word(),
            'quantity' => 2,
            'price' => 2
        ];
        $productLine3 = [
            'name' => $this->faker->word(),
            'quantity' => 3,
            'price' => 3
        ];
        $this->loadFixtures([
            new InvoiceFixture(
                $customerName,
                $customerEmail,
                $invoiceStatus,
                [$productLine1, $productLine2, $productLine3]
            )
        ]);
        sleep(1);
        $uuid = $this->getFixtureUuid($customerName);
        $this->subject->__invoke(new DeliveredCommand($uuid));

        $invoice = $this->repository->findById($uuid);

        self::assertEquals(Status::SentToClient, $invoice->getStatus());
        self::assertNotEquals($invoice->getCreatedAt()->getTimestamp(), $invoice->getUpdatedAt()->getTimestamp());
    }

    public function testDeliveredWithStatusCheckFailure(): void
    {
        $customerName = $this->faker->name();
        $customerEmail = $this->faker->email();
        $invoiceStatus = Status::Draft;
        $productLine1 = [
            'name' => $this->faker->word(),
            'quantity' => 1,
            'price' => 1
        ];
        $productLine2 = [
            'name' => $this->faker->word(),
            'quantity' => 2,
            'price' => 2
        ];
        $productLine3 = [
            'name' => $this->faker->word(),
            'quantity' => 3,
            'price' => 3
        ];
        $this->loadFixtures([
            new InvoiceFixture(
                $customerName,
                $customerEmail,
                $invoiceStatus,
                [$productLine1, $productLine2, $productLine3]
            )
        ]);
        $uuid = $this->getFixtureUuid($customerName);
        $this->expectException(InvoiceDeliveryException::class);
        $this->subject->__invoke(new DeliveredCommand($uuid));
    }
}
