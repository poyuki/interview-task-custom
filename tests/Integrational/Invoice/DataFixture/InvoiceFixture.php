<?php

declare(strict_types=1);

namespace App\Tests\Integrational\Invoice\DataFixture;

use App\Invoice\Domain\Model\Enum\Status;
use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Model\InvoiceProductLine;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Ramsey\Uuid\UuidInterface;

class InvoiceFixture extends Fixture
{
    public function __construct(
        private readonly ?string $customerName = null,
        private readonly ?string $customerEmail = null,
        private readonly ?Status $status = null,
        private readonly array $productLines = []
    ) {
    }

    /**
     * @inheritDoc
     */
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $invoice = new Invoice(
            $this->customerName ?? $faker->name(),
            $this->customerEmail ?? $faker->email(),
        );

        foreach ($this->productLines as $productLine) {
            $invoice->addProductLineToInvoice(
                new InvoiceProductLine(
                    $productLine['name'],
                    $productLine['quantity'],
                    $productLine['price'],
                    $invoice
                )
            );
        }

        if ($this->status) {
            $invoice->setStatus($this->status);
        }

        $manager->persist($invoice);
        $manager->flush();
    }
}
