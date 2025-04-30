<?php
declare(strict_types=1);

namespace App\Invoice\Domain\Model\Enum;

enum Status: string
{
    case Draft = 'draft';
    case Sending = 'sending';
    case SentToClient = 'sent-to-client';
}
