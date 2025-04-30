<?php

declare(strict_types=1);

namespace App\Invoice\Application\Command\Delivered;

class DeliveredCommand
{
    public function __construct(public readonly string $referenceId)
    {
    }

}
