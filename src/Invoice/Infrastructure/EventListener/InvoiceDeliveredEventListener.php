<?php

declare(strict_types=1);

namespace App\Invoice\Infrastructure\EventListener;

use App\Invoice\Application\Command\Delivered\DeliveredCommand;
use App\Invoice\Application\Command\Delivered\DeliveredCommandHandler;
use App\Invoice\Application\Exception\InvoiceDeliveryException;
use App\Invoice\Application\Exception\NotFoundException;
use App\Notification\Application\Event\ResourceDeliveredEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

readonly class InvoiceDeliveredEventListener
{
    public function __construct(private DeliveredCommandHandler $handler)
    {
    }

    /**
     * @throws InvoiceDeliveryException
     * @throws NotFoundException
     */
    #[AsEventListener]
    public function __invoke(ResourceDeliveredEvent $resourceDeliveredEvent): void
    {
        ($this->handler)(new DeliveredCommand($resourceDeliveredEvent->referenceId));
    }
}
