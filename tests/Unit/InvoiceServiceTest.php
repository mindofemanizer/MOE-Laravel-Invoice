<?php

declare(strict_types=1);

use MOE\Invoice\Facades\Invoice;
use MOE\Invoice\Models\Invoice as InvoiceModel;
use MOE\Invoice\Services\InvoiceService;
use MOE\Invoice\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->service = app(InvoiceService::class);
});

it('resolves invoice service from container', function () {
    expect($this->service)->toBeInstanceOf(InvoiceService::class);
});

it('creates invoice with items', function () {
    $invoice = $this->service->create([
        'tenant_id' => 1,
        'tax_rate' => 11,
    ], [
        ['description' => 'Item A', 'quantity' => 2, 'unit_price' => 10000],
        ['description' => 'Item B', 'quantity' => 1, 'unit_price' => 50000],
    ]);

    expect($invoice->status)->toBe('draft');
    expect($invoice->items)->toHaveCount(2);
    expect((float) $invoice->subtotal)->toBe(70000.0);
    expect((float) $invoice->tax_amount)->toBe(7700.0);
    expect((float) $invoice->total)->toBe(77700.0);
});

it('sends invoice', function () {
    $invoice = $this->service->create(['tenant_id' => 1], [
        ['description' => 'Test', 'quantity' => 1, 'unit_price' => 50000],
    ]);

    $sent = $this->service->send($invoice);

    expect($sent->status)->toBe('sent');
    expect($sent->issued_at)->not->toBeNull();
});

it('marks invoice as paid', function () {
    $invoice = $this->service->create(['tenant_id' => 1], [
        ['description' => 'Test', 'quantity' => 1, 'unit_price' => 50000],
    ]);

    $paid = $this->service->markPaid($invoice, 50000);

    expect($paid->status)->toBe('paid');
    expect((float) $paid->paid_amount)->toBe(50000.0);
});

it('cancels invoice', function () {
    $invoice = $this->service->create(['tenant_id' => 1], [
        ['description' => 'Test', 'quantity' => 1, 'unit_price' => 50000],
    ]);

    $cancelled = $this->service->cancel($invoice, 'Client batal');

    expect($cancelled->status)->toBe('cancelled');
    expect($cancelled->cancelled_at)->not->toBeNull();
});

it('adds item to existing invoice', function () {
    $invoice = $this->service->create(['tenant_id' => 1], [
        ['description' => 'Item A', 'quantity' => 1, 'unit_price' => 30000],
    ]);

    $updated = $this->service->addItem($invoice, [
        'description' => 'Item B', 'quantity' => 2, 'unit_price' => 10000,
    ]);

    expect($updated->items)->toHaveCount(2);
    expect((float) $updated->total)->toBe(50000.0);
});

it('generates unique invoice number', function () {
    $a = $this->service->create(['tenant_id' => 1], [['description' => 'A', 'quantity' => 1, 'unit_price' => 100]]);
    $b = $this->service->create(['tenant_id' => 1], [['description' => 'B', 'quantity' => 1, 'unit_price' => 100]]);

    expect($a->invoice_number)->not->toBe($b->invoice_number);
});

it('facade delegates to service', function () {
    $invoice = Invoice::create(['tenant_id' => 1], [
        ['description' => 'Test', 'quantity' => 1, 'unit_price' => 100],
    ]);

    expect($invoice)->toBeInstanceOf(InvoiceModel::class);
    expect(Invoice::send($invoice)->status)->toBe('sent');
});
