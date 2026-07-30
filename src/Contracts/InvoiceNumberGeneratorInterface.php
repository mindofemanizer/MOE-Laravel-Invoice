<?php

declare(strict_types=1);

namespace MOE\Invoice\Contracts;

interface InvoiceNumberGeneratorInterface
{
    public function generate(?string $prefix = null, ?int $tenantId = null): string;
}
