<?php

declare(strict_types=1);

namespace App\Invoice\Application\Command\Create;

readonly class CreateCommand
{
    public function __construct(
        public string $customerName,
        public string $customerEmail,
        public array $productLines = []
    ) {
    }
}
