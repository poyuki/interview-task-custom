<?php

declare(strict_types=1);

namespace App\Notification\Domain\Api;

use App\Notification\Domain\Exception\NotSupportedTemplateException;

interface TemplateBuilderInterface
{
    /**
     * @throws NotSupportedTemplateException
     */
    public function build(string $templateId, array $data): string;
}
