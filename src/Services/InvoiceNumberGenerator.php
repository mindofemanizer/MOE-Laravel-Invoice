<?php

declare(strict_types=1);

namespace Moe\Invoice\Services;

use Illuminate\Support\Facades\DB;
use Moe\Invoice\Contracts\InvoiceNumberGeneratorInterface;
use Moe\Invoice\Models\InvoiceSequence;

class InvoiceNumberGenerator implements InvoiceNumberGeneratorInterface
{
    public function __construct(
        protected array $config = [],
    ) {
        $this->config = config('moe-invoice');
    }

    public function generate(?string $prefix = null, ?int $tenantId = null): string
    {
        $prefix = $prefix ?: $this->config['prefix'];
        $digits = $this->config['digits'];

        $sequence = DB::transaction(function () use ($prefix, $tenantId) {
            $seq = InvoiceSequence::firstOrCreate(
                ['tenant_id' => $tenantId, 'prefix' => $prefix],
                ['last_number' => 0],
            );

            $seq->increment('last_number');

            return $seq;
        });

        $number = str_pad((string) $sequence->fresh()->last_number, $digits, '0', STR_PAD_LEFT);

        return "{$prefix}-{$number}";
    }
}
