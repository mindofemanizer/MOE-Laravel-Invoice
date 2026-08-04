<?php

declare(strict_types=1);

namespace Moe\Invoice\Facades;

use Illuminate\Support\Facades\Facade;
use Moe\Invoice\Services\InvoiceService;

/**
 * @method static \Moe\Invoice\Models\Invoice create(array $data, array $items = [], ?string $prefix = null)
 * @method static \Moe\Invoice\Models\Invoice send(\Moe\Invoice\Models\Invoice $invoice)
 * @method static \Moe\Invoice\Models\Invoice markPaid(\Moe\Invoice\Models\Invoice $invoice, float $amount, ?string $paymentId = null)
 * @method static \Moe\Invoice\Models\Invoice cancel(\Moe\Invoice\Models\Invoice $invoice, ?string $reason = null)
 * @method static \Moe\Invoice\Models\Invoice markOverdue(\Moe\Invoice\Models\Invoice $invoice)
 * @method static \Moe\Invoice\Models\Invoice recalculate(\Moe\Invoice\Models\Invoice $invoice)
 * @method static \Moe\Invoice\Models\Invoice addItem(\Moe\Invoice\Models\Invoice $invoice, array $itemData)
 */
class Invoice extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return InvoiceService::class;
    }
}
