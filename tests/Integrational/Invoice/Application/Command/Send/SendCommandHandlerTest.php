<?php

declare(strict_types=1);

namespace App\Tests\Integrational\Invoice\Application\Command\Send;

use App\Invoice\Application\Command\Send\SendCommand;
use App\Invoice\Application\Command\Send\SendCommandHandler;
use App\Invoice\Application\Exception\InvoiceSendingException;
use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Domain\Model\Enum\Status;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use App\Notification\Domain\Api\NotificationFacadeInterface;
use App\Notification\Domain\Api\TemplateBuilderInterface;
use App\Notification\Domain\Dto\NotificationData;
use App\Tests\Integrational\Invoice\DataFixture\InvoiceFixture;
use App\Tests\Integrational\Invoice\DataFixture\Trait\FixtureTrait;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\MockObject\MockObject;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class SendCommandHandlerTest extends KernelTestCase
{
    use FixtureTrait;

    private InvoiceRepositoryInterface $repository;
    private NotificationFacadeInterface|MockObject $notificationFacadeMock;
    private TemplateBuilderInterface|MockObject $templateBuilderMock;
    private UuidFactory $uuidGenerator;
    private Generator $faker;
    private SendCommandHandler $subject;

    protected function setUp(): void
    {
        $this->uuidGenerator = new UuidFactory();
        $this->faker = Factory::create();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->repository = self::getContainer()->get(InvoiceRepositoryInterface::class);
        $this->notificationFacadeMock = self::createMock(NotificationFacadeInterface::class);
        $this->templateBuilderMock = self::createMock(TemplateBuilderInterface::class);
        $this->subject = new SendCommandHandler(
            $this->repository,
            $this->notificationFacadeMock,
            $this->templateBuilderMock
        );
    }

    public function testSendWithNotFoundFailure(): void
    {
        $this->expectException(NotFoundException::class);

        $this->subject->__invoke(new SendCommand($this->uuidGenerator->uuid4()->toString()));
    }

    public function testSendSuccess(): void
    {
        $customerName = $this->faker->name();
        $customerEmail = $this->faker->email();
        $template = $this->faker->sentence();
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
        sleep(1);
        $uuid = $this->getFixtureUuid($customerName);
        $this->notificationFacadeMock->method('notify')->with(
            new NotificationData(
                Uuid::fromString($uuid),
                $customerEmail,
                sprintf('Invoice #%s', $uuid),
                $template
            )
        );
        $this->templateBuilderMock->method('build')->with('invoice', [
            'customerName' => $customerName,
            'productLines' => [$productLine1, $productLine2, $productLine3]
        ])->willReturn($template);

        $this->subject->__invoke(new SendCommand($uuid));

        $invoice = $this->repository->findById($uuid);

        self::assertEquals(Status::Sending, $invoice->getStatus());

        self::assertNotEquals($invoice->getCreatedAt()->getTimestamp(), $invoice->getUpdatedAt()->getTimestamp());
    }

    public function testSendWithStatusValidationFailure(): void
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

        $uuid = $this->getFixtureUuid($customerName);
        $this->expectException(InvoiceSendingException::class);
        $this->subject->__invoke(new SendCommand($uuid));
    }

    public function testSendWithEmptyProductLineFailure(): void
    {
        $customerName = $this->faker->name();
        $customerEmail = $this->faker->email();
        $invoiceStatus = Status::Draft;
        $this->loadFixtures([
            new InvoiceFixture(
                $customerName,
                $customerEmail,
                $invoiceStatus,
                []
            )
        ]);

        $uuid = $this->getFixtureUuid($customerName);
        $this->expectException(InvoiceSendingException::class);
        $this->subject->__invoke(new SendCommand($uuid));
    }

    public function testSendWithZeroPriceFailure(): void
    {
        $customerName = $this->faker->name();
        $customerEmail = $this->faker->email();
        $invoiceStatus = Status::Draft;
        $productLine1 = [
            'name' => $this->faker->word(),
            'quantity' => 0,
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
        $this->expectException(InvoiceSendingException::class);
        $this->subject->__invoke(new SendCommand($uuid));
    }

    public function testSendWithZeroQuantityFailure(): void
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
            'price' => 0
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
        $this->expectException(InvoiceSendingException::class);
        $this->subject->__invoke(new SendCommand($uuid));
    }
}
