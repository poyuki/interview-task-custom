<?php

declare(strict_types=1);

namespace App\Tests\Integrational\Invoice\Application\Query;

use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Application\Query\Entity\InvoiceView;
use App\Invoice\Application\Query\InvoiceQueryService;
use App\Invoice\Domain\Model\Enum\Status;
use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use App\Tests\Integrational\Invoice\DataFixture\InvoiceFixture;
use App\Tests\Integrational\Invoice\DataFixture\Trait\FixtureTrait;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Factory;
use Faker\Generator;
use Ramsey\Uuid\UuidFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class InvoiceQueryServiceTest extends KernelTestCase
{
    use FixtureTrait;

    private InvoiceQueryService $subject;
    private UuidFactory $uuidGenerator;
    private Generator $faker;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->uuidGenerator = new UuidFactory();
        $this->faker = Factory::create();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->subject = new InvoiceQueryService(self::getContainer()->get(InvoiceRepositoryInterface::class));
    }

    public function testViewNotFound(): void
    {
        $this->expectException(NotFoundException::class);
        $this->subject->view($this->uuidGenerator->uuid4()->toString());
    }

    public function testView(): void
    {
        $uuid = $this->uuidGenerator->uuid4();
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

        $invoiceView = $this->subject->view($uuid);
        $invoiceViewArray = $invoiceView->jsonSerialize();
        self::assertEquals($uuid, $invoiceViewArray['invoiceId']);
        self::assertEquals($invoiceStatus->value, $invoiceViewArray['invoiceStatus']);
        self::assertEquals($customerName, $invoiceViewArray['customerName']);
        self::assertEquals($customerEmail, $invoiceViewArray['customerEmail']);
        self::assertEquals(14, $invoiceViewArray['invoiceTotalPrice']);

        self::assertCount(3, $invoiceViewArray['invoiceProductLines']);

        $invoiceProductLineViewArray1 = $invoiceViewArray['invoiceProductLines'][0]->jsonSerialize();
        self::assertEquals($productLine1['name'], $invoiceProductLineViewArray1['productName']);
        self::assertEquals($productLine1['quantity'], $invoiceProductLineViewArray1['quantity']);
        self::assertEquals($productLine1['price'], $invoiceProductLineViewArray1['unitPrice']);
        self::assertEquals(1, $invoiceProductLineViewArray1['totalPrice']);

        $invoiceProductLineViewArray2 = $invoiceViewArray['invoiceProductLines'][1]->jsonSerialize();
        self::assertEquals($productLine2['name'], $invoiceProductLineViewArray2['productName']);
        self::assertEquals($productLine2['quantity'], $invoiceProductLineViewArray2['quantity']);
        self::assertEquals($productLine2['price'], $invoiceProductLineViewArray2['unitPrice']);
        self::assertEquals(4, $invoiceProductLineViewArray2['totalPrice']);

        $invoiceProductLineViewArray3 = $invoiceViewArray['invoiceProductLines'][2]->jsonSerialize();
        self::assertEquals($productLine3['name'], $invoiceProductLineViewArray3['productName']);
        self::assertEquals($productLine3['quantity'], $invoiceProductLineViewArray3['quantity']);
        self::assertEquals($productLine3['price'], $invoiceProductLineViewArray3['unitPrice']);
        self::assertEquals(9, $invoiceProductLineViewArray3['totalPrice']);
    }
}
