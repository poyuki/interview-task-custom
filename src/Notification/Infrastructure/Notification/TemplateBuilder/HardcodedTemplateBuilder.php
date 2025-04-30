<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Notification\TemplateBuilder;

use App\Notification\Domain\Api\TemplateBuilderInterface;
use App\Notification\Domain\Exception\NotSupportedTemplateException;

class HardcodedTemplateBuilder implements TemplateBuilderInterface
{
    private const HARDCODED_TEMPlATES = ['invoice' => 'provideInvoiceTemplate'];

    public function build(string $templateId, array $data): string
    {
        $method = self::HARDCODED_TEMPlATES[$templateId]
            ?? throw new NotSupportedTemplateException("Template $templateId not supported");

        return $this->$method($data);
    }

    private function provideInvoiceTemplate(array $data): string
    {
        $customerName = $data['customerName'];
        $productLines = $data['productLines'];
        $productLinesString = '';
        foreach ($productLines as $productLine) {
            $productLinesString .= sprintf(
                "%s with price %s and quantity %s\n",
                $productLine['name'],
                $productLine['price'],
                $productLine['quantity']
            );
        }

        return
            <<<TEMPLATE
Dear $customerName,
We are sending you an invoice for the following product lines:
$productLinesString
TEMPLATE;
    }
}
