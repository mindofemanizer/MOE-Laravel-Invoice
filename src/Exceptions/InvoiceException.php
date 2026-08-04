<?php

declare(strict_types=1);

namespace Moe\Invoice\Exceptions;

use RuntimeException;

class InvoiceException extends RuntimeException
{
    public static function invalidStatus(string $current, string $expected): self
    {
        return new self("Invoice status [{$current}] cannot transition to [{$expected}].");
    }

    public static function alreadyPaid(): self
    {
        return new self('Invoice has already been paid.');
    }

    public static function alreadyCancelled(): self
    {
        return new self('Invoice has already been cancelled.');
    }
}
