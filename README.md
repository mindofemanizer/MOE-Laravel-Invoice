# MOE Laravel Invoice

Package invoice lifecycle untuk Laravel â€” multi-tenant, auto-numbering, rekonsiliasi pembayaran, PDF.

## Persyaratan

- PHP `^8.2`
- Laravel `^11 | ^12 | ^13`

## Instalasi

```bash
composer require moe/laravel-invoice:dev-main
php artisan vendor:publish --provider="Moe\\Invoice\\InvoiceServiceProvider" --tag="moe-invoice-config"
php artisan migrate
```

## Mulai Cepat

### 1. Buat invoice

```php
use Moe\Invoice\Facades\Invoice;

$invoice = Invoice::create(
    ['tenant_id' => 1, 'tax_rate' => 11],
    [
        ['description' => 'Jasa Notaris Akta Jual Beli', 'quantity' => 1, 'unit_price' => 5000000],
        ['description' => 'Biaya Cek Sertifikat', 'quantity' => 1, 'unit_price' => 500000],
    ]
);

// Subtotal: 5.500.000, Tax (11%): 605.000, Total: 6.105.000
```

### 2. Kirim invoice

```php
$sentInvoice = Invoice::send($invoice);
// status -> 'sent', issued_at -> now
```

### 3. Tandai dibayar

```php
$paidInvoice = Invoice::markPaid($sentInvoice, 6105000);
// status -> 'paid', paid_amount -> 6105000
```

### 4. Batalkan

```php
$cancelled = Invoice::cancel($invoice, 'Permintaan client');
```

### 5. Tambah item ke invoice existing

```php
$updated = Invoice::addItem($invoice, [
    'description' => 'Biaya Tambahan',
    'quantity' => 1,
    'unit_price' => 200000,
]);
// Total otomatis di-recalculate
```

## Status Invoice

```
draft â†’ sent â†’ overdue
         â†“        â†“
      partial â†’ paid
         â†“
   cancelled / refunded
```

## Billable (Trait)

```php
use Moe\Invoice\Traits\Billable;

class Order extends Model
{
    use Billable;

    // $order->invoices()         -> MorphMany
    // $order->createInvoice(..)  -> Invoice (via service)
}
```

## Nomor Invoice Otomatis

Gunakan `InvoiceNumberGenerator` dengan prefix + sequence per tenant:

```php
// Format: INV-000001, INV-000002, ...
// Atur prefix & digits di config
'prefix' => 'INV',
'digits' => 6,
```

## Listener Payment (Integrasi MOE-Payment)

Pasang listener untuk auto-reconcile saat payment sukses:

```php
// EventServiceProvider.php
use Moe\Invoice\Listeners\PaymentPaidListener;

protected $listen = [
    'payment.paid' => [PaymentPaidListener::class],
];
```

## Konfigurasi

```php
// config/moe-invoice.php
return [
    'prefix' => env('INVOICE_PREFIX', 'INV'),
    'digits' => env('INVOICE_DIGITS', 6),
    'default_status' => 'draft',
    'tax' => ['name' => 'PPN', 'rate' => 11],
    'currency' => 'IDR',
    'payment' => ['auto_reconcile' => true, 'grace_days' => 0],
    'pdf' => ['enabled' => true, 'disk' => 'local', 'path' => 'invoices'],
];
```

## Testing

```bash
composer test
```

## Lisensi

MIT Â© MOE (MindOfEmanizer)
