<?php

declare(strict_types=1);

namespace App\Invoice\Application\Command\Send;

readonly class SendCommand
{

    public function __construct(public string $id)
    {
    }
}
