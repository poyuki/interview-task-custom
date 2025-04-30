<?php

declare(strict_types=1);

namespace App\Invoice\Domain\Repository;

use App\Invoice\Domain\Model\Invoice;

interface InvoiceRepositoryInterface
{
    public function findById(string $id): ?Invoice;

    public function save(Invoice $invoice): void;
}
