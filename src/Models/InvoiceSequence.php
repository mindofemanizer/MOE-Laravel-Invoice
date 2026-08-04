<?php

declare(strict_types=1);

namespace Moe\Invoice\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSequence extends Model
{
    protected $fillable = [
        'tenant_id',
        'prefix',
        'last_number',
    ];

    protected $table = 'invoice_sequences';
}
