<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Notification\TemplateBuilder\ServiceProvider;

use App\Notification\Domain\Api\TemplateBuilderInterface;
use App\Notification\Infrastructure\Notification\TemplateBuilder\HardcodedTemplateBuilder;
use App\Notification\Infrastructure\Notification\TemplateBuilder\TwigTemplateBuilder;

readonly class TemplateBuilderServiceProvider
{
    public function __construct(
        private HardcodedTemplateBuilder $hardcodedTemplateProvider,
        private TwigTemplateBuilder $twigTemplateProvider,
        private string $templateEngine
    ) {
    }

    public function provide(): TemplateBuilderInterface
    {
        return match ($this->templateEngine) {
            'hardcoded' => $this->hardcodedTemplateProvider,
            'twig' => $this->twigTemplateProvider,
            default => throw new \RuntimeException('not supported template engine')
        };
    }
}
