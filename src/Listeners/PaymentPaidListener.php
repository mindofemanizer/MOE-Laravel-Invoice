<?php

declare(strict_types=1);

namespace Moe\Invoice\Listeners;

use Illuminate\Support\Facades\Log;
use Moe\Invoice\Models\Invoice;
use Moe\Invoice\Services\InvoiceService;

class PaymentPaidListener
{
    public function __construct(
        protected InvoiceService $invoiceService,
    ) {}

    public function handle(object $event): void
    {
        $invoiceNumber = $event->invoiceNumber ?? $event->payload['invoice_number'] ?? null;

        if (! $invoiceNumber) {
            return;
        }

        $invoice = Invoice::where('invoice_number', $invoiceNumber)->first();

        if (! $invoice) {
            Log::warning("[MOE Invoice] Payment received for unknown invoice: {$invoiceNumber}");
            return;
        }

        $this->invoiceService->markPaid($invoice, $event->amount ?? $invoice->total, $event->paymentId ?? null);
    }
}
