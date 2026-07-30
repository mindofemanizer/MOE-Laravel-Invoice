<?php

declare(strict_types=1);

namespace MOE\Invoice\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
        'subtotal',
        'metadata',
    ];

    protected $casts = [
        'quantity' => 'float',
        'unit_price' => 'float',
        'subtotal' => 'float',
        'metadata' => 'array',
    ];

    protected $table = 'invoice_items';

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
