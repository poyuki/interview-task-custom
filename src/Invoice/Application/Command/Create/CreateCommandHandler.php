<?php

declare(strict_types=1);

namespace App\Invoice\Application\Command\Create;

use App\Invoice\Domain\Factory\InvoiceFactory;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;

readonly class CreateCommandHandler
{
    public function __construct(
        private InvoiceFactory $invoiceFactory,
        private InvoiceRepositoryInterface $repository,
    ) {
    }

    public function __invoke(CreateCommand $command): string
    {
        $invoice = $this->invoiceFactory->create(
            $command->customerName,
            $command->customerEmail,
            $command->productLines
        );
        $this->repository->save($invoice);

        return $invoice->getId()->toString();
    }
}
