<?php

declare(strict_types=1);

namespace App\Invoice\Infrastructure\Http\Request\Entity;

use Symfony\Component\Validator\Constraints as Assert;

class InvoiceProductLine
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 50)]
    public string $name;
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    public int $quantity;
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    public int $price;

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'quantity' => $this->quantity,
            'price' => $this->price,
        ];
    }
}
