<?php

declare(strict_types=1);

namespace App\Tests\Integrational\Invoice\Application\Command\Create;

use App\Invoice\Application\Command\Create\CreateCommand;
use App\Invoice\Application\Command\Create\CreateCommandHandler;
use App\Invoice\Domain\Factory\InvoiceFactory;
use App\Invoice\Domain\Model\Enum\Status;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use Faker\Factory;
use Faker\Generator;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use function PHPUnit\Framework\assertEquals;

class CreateCommandHandlerTest extends KernelTestCase
{
    private CreateCommandHandler $subjet;
    private InvoiceRepositoryInterface $invoiceRepository;
    private Generator $faker;

    protected function setUp(): void
    {
        $this->invoiceRepository = self::getContainer()->get(InvoiceRepositoryInterface::class);
        $this->faker = Factory::create();

        $this->subjet = new CreateCommandHandler(
            self::getContainer()->get(InvoiceFactory::class),
            $this->invoiceRepository
        );
    }

    public function testSuccessfulCreation()
    {
        $customerName = $this->faker->name();
        $customerEmail = $this->faker->safeEmail();
        $productLines = [
            [
                "name" => $this->faker->word(),
                "quantity" => 2,
                "price" => 2
            ]
        ];
        $uuid = $this->subjet->__invoke(new CreateCommand(
            $customerName,
            $customerEmail,
            $productLines
        ));

        $invoice = $this->invoiceRepository->findById($uuid);

        self::assertEquals($customerName, $invoice->getCustomerName());
        self::assertEquals($customerEmail, $invoice->getCustomerEmail());
        self::assertEquals(Status::Draft, $invoice->getStatus());
        self::assertEquals($invoice->getCreatedAt()->getTimestamp(), $invoice->getUpdatedAt()->getTimestamp());
        self::assertCount(1, $invoice->getInvoiceProductLines());
        self::assertEquals($productLines[0]['name'], $invoice->getInvoiceProductLines()->get(0)->getName());
        self::assertEquals($productLines[0]['quantity'], $invoice->getInvoiceProductLines()->get(0)->getQuantity());
        self::assertEquals($productLines[0]['price'], $invoice->getInvoiceProductLines()->get(0)->getPrice());
    }
}
