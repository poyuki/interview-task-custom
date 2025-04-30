<?php

declare(strict_types=1);

namespace App\Invoice\Infrastructure\Http\Request;

use App\Invoice\Infrastructure\Http\Request\Entity\InvoiceProductLine;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

class CreateInvoiceRequest
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 50)]
    public string $customerName;
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 50)]
    public string $customerEmail;

    /** @var array<InvoiceProductLine> */
    #[Assert\Valid]
    #[Assert\Type('array')]
    public array $productLines;

    public static function fromRequest(Request $request): static
    {
        $jsonRequest = $request->toArray();

        $createUserRequest = new static();

        $createUserRequest->customerName = $jsonRequest['customerName'] ?? '';
        $createUserRequest->customerEmail = $jsonRequest['customerEmail'] ?? '';

        $productLines = [];
        foreach (($jsonRequest['productLines'] ?? []) as $productLine) {
            $invoiceProductLineObject = new InvoiceProductLine();
            $invoiceProductLineObject->name = $productLine['name'] ?? '';
            $invoiceProductLineObject->price = $productLine['price'] ?? 0;
            $invoiceProductLineObject->quantity = $productLine['quantity'] ?? 0;
            $productLines[] = $invoiceProductLineObject;
        }
        $createUserRequest->productLines = $productLines;

        return $createUserRequest;
    }
}
