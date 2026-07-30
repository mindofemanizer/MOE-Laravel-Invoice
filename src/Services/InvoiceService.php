<?php

declare(strict_types=1);

namespace MOE\Invoice\Services;

use Illuminate\Support\Facades\DB;
use MOE\Invoice\Contracts\InvoiceNumberGeneratorInterface;
use MOE\Invoice\Models\Invoice;

class InvoiceService
{
    public function __construct(
        protected InvoiceNumberGeneratorInterface $numberGenerator,
    ) {}

    public function create(array $data, array $items = [], ?string $prefix = null): Invoice
    {
        return DB::transaction(function () use ($data, $items, $prefix) {
            $data['invoice_number'] = $this->numberGenerator->generate($prefix, $data['tenant_id'] ?? null);
            $data['status'] ??= 'draft';
            $data['currency'] ??= 'IDR';

            $invoice = Invoice::create($data);

            foreach ($items as $item) {
                $item['subtotal'] = ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0);
                $invoice->items()->create($item);
            }

            $this->recalculate($invoice);

            return $invoice->fresh(['items']);
        });
    }

    public function send(Invoice $invoice): Invoice
    {
        $invoice->update([
            'status' => 'sent',
            'issued_at' => now(),
        ]);

        return $invoice->fresh();
    }

    public function markPaid(Invoice $invoice, float $amount, ?string $paymentId = null): Invoice
    {
        $paidAmount = ($invoice->paid_amount ?? 0) + $amount;
        $status = $paidAmount >= $invoice->total ? 'paid' : 'partial';

        $invoice->update([
            'status' => $status,
            'paid_amount' => $paidAmount,
            'paid_at' => $status === 'paid' ? now() : $invoice->paid_at,
        ]);

        return $invoice->fresh();
    }

    public function cancel(Invoice $invoice, ?string $reason = null): Invoice
    {
        $invoice->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'notes' => $reason ? ($invoice->notes . "\n[CANCEL] " . $reason) : $invoice->notes,
        ]);

        return $invoice->fresh();
    }

    public function markOverdue(Invoice $invoice): Invoice
    {
        if ($invoice->status === 'sent' && $invoice->due_date && now()->gt($invoice->due_date)) {
            $invoice->update(['status' => 'overdue']);
        }

        return $invoice->fresh();
    }

    public function recalculate(Invoice $invoice): Invoice
    {
        $subtotal = $invoice->items()->sum('subtotal');
        $discount = $invoice->discount_amount ?? 0;
        $taxRate = $invoice->tax_rate ?? 0;
        $afterDiscount = $subtotal - $discount;
        $taxAmount = $afterDiscount * ($taxRate / 100);
        $total = $afterDiscount + $taxAmount;

        $invoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ]);

        return $invoice->fresh();
    }

    public function addItem(Invoice $invoice, array $itemData): Invoice
    {
        $itemData['subtotal'] = ($itemData['quantity'] ?? 1) * ($itemData['unit_price'] ?? 0);
        $invoice->items()->create($itemData);

        return $this->recalculate($invoice);
    }
}
