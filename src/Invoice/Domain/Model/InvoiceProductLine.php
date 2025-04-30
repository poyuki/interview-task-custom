<?php

declare(strict_types=1);

namespace App\Invoice\Domain\Model;

use DateTimeImmutable;
use DateTimeInterface;
use Ramsey\Uuid\UuidInterface;

class InvoiceProductLine
{
    private UuidInterface $id;

    public function __construct(
        private readonly string $name,
        private readonly int $quantity,
        private readonly int $price,
        private readonly Invoice $invoice,
        private readonly DateTimeInterface $createdAt = new DateTimeImmutable(),
        private DateTimeInterface $updatedAt = new DateTimeImmutable(),
    ) {
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getInvoice(): Invoice
    {
        return $this->invoice;
    }

    public function getCreatedAt(): DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeInterface
    {
        return $this->updatedAt;
    }
}
