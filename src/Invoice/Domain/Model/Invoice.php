<?php

declare(strict_types=1);

namespace App\Invoice\Domain\Model;

use App\Invoice\Domain\Model\Enum\Status;
use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Ramsey\Uuid\UuidInterface;

class Invoice
{
    private UuidInterface $id;
    private Status $status = Status::Draft;

    /**
     * @param Collection<InvoiceProductLine> $invoiceProductLines
     */
    public function __construct(
        private readonly string $customerName,
        private readonly string $customerEmail,
        private readonly DateTimeInterface $createdAt = new DateTimeImmutable(),
        private DateTimeInterface $updatedAt = new DateTimeImmutable(),
        private Collection $invoiceProductLines = new ArrayCollection()
    ) {
    }

    public function isNotifiable(): bool
    {
        if ($this->status !== Status::Draft) {
            return false;
        }

        if ($this->invoiceProductLines->count() === 0) {
            return false;
        }

        foreach ($this->invoiceProductLines as $invoiceProductLine) {
            if ($invoiceProductLine->getQuantity() <= 0 || $invoiceProductLine->getPrice() <= 0) {
                return false;
            }
        }
        return true;
    }

    public function isDeliverable(): bool
    {
        return $this->status === Status::Sending;
    }

    public function notify(): void
    {
        $this->status = Status::Sending;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function deliver(): void
    {
        $this->status = Status::SentToClient;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function addProductLineToInvoice(InvoiceProductLine $invoiceProductLine): void
    {
        $this->invoiceProductLines->add($invoiceProductLine);
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function getCustomerEmail(): string
    {
        return $this->customerEmail;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * @return Collection<InvoiceProductLine>
     */
    public function getInvoiceProductLines(): Collection
    {
        return $this->invoiceProductLines;
    }

    public function setId(UuidInterface $uuid): void
    {
        $this->id = $uuid;
    }

    public function setStatus(Status $status): void
    {
        $this->status = $status;
    }

}
