<?php

declare(strict_types=1);

namespace MOE\Invoice\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'tenant_id',
        'billable_type',
        'billable_id',
        'invoice_number',
        'status',
        'currency',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'total',
        'paid_amount',
        'due_date',
        'issued_at',
        'paid_at',
        'cancelled_at',
        'notes',
        'terms',
        'metadata',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'tax_rate' => 'float',
        'tax_amount' => 'float',
        'discount_amount' => 'float',
        'total' => 'float',
        'paid_amount' => 'float',
        'due_date' => 'datetime',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'metadata' => 'array',
    ];

    protected $table = 'invoices';

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function isDraft(): bool { return $this->status === 'draft'; }
    public function isSent(): bool { return $this->status === 'sent'; }
    public function isPaid(): bool { return $this->status === 'paid'; }
    public function isOverdue(): bool { return $this->status === 'overdue'; }
    public function isCancelled(): bool { return $this->status === 'cancelled'; }
    public function isRefunded(): bool { return $this->status === 'refunded'; }
}
