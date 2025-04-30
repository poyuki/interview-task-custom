<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Notification\TemplateBuilder;

use App\Notification\Domain\Api\TemplateBuilderInterface;
use App\Notification\Domain\Exception\NotSupportedTemplateException;
use Twig\Environment;
use Twig\Error\LoaderError;


readonly class TwigTemplateBuilder implements TemplateBuilderInterface
{
    public function __construct(private Environment $twig)
    {
    }

    public function build(string $templateId, array $data): string
    {
        try {
            return $this->twig->render("$templateId.html.twig", $data);
        } catch (LoaderError $e) {
            throw new NotSupportedTemplateException("Template $templateId not supported: " . $e->getMessage());
        }
    }
}
