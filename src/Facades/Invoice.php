<?php

declare(strict_types=1);

namespace MOE\Invoice\Facades;

use Illuminate\Support\Facades\Facade;
use MOE\Invoice\Services\InvoiceService;

/**
 * @method static \MOE\Invoice\Models\Invoice create(array $data, array $items = [], ?string $prefix = null)
 * @method static \MOE\Invoice\Models\Invoice send(\MOE\Invoice\Models\Invoice $invoice)
 * @method static \MOE\Invoice\Models\Invoice markPaid(\MOE\Invoice\Models\Invoice $invoice, float $amount, ?string $paymentId = null)
 * @method static \MOE\Invoice\Models\Invoice cancel(\MOE\Invoice\Models\Invoice $invoice, ?string $reason = null)
 * @method static \MOE\Invoice\Models\Invoice markOverdue(\MOE\Invoice\Models\Invoice $invoice)
 * @method static \MOE\Invoice\Models\Invoice recalculate(\MOE\Invoice\Models\Invoice $invoice)
 * @method static \MOE\Invoice\Models\Invoice addItem(\MOE\Invoice\Models\Invoice $invoice, array $itemData)
 */
class Invoice extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return InvoiceService::class;
    }
}
