<?php

declare(strict_types=1);

namespace MOE\Invoice\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use MOE\Invoice\Models\Invoice;

trait Billable
{
    public function invoices(): MorphMany
    {
        return $this->morphMany(Invoice::class, 'billable');
    }

    public function createInvoice(array $data, array $items = [], ?string $prefix = null): Invoice
    {
        return app(\MOE\Invoice\Services\InvoiceService::class)
            ->create(array_merge($data, [
                'billable_type' => $this->getMorphClass(),
                'billable_id' => $this->getKey(),
            ]), $items, $prefix);
    }
}
