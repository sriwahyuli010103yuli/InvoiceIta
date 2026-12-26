<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Services\InvoiceFormattingService;
use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invoice extends Model
{
    /** @use HasFactory<InvoiceFactory> */
    use HasFactory;

    protected $fillable = [
        'uuid',
        'invoice_number',
        'status',
        'customer_id',
        'customer_name',
        'customer_address',
        'customer_code',
        'invoice_date',
        'termin_days',
        'due_date',
        'company_name',
        'company_tagline',
        'company_address',
        'bank_name',
        'bank_account',
        'bank_account_name',
        'payment_note',
        'use_ppn',
        'ppn_rate',
        'use_pph23',
        'pph23_rate',
        'subtotal_dpp',
        'ppn_amount',
        'total_tagihan',
        'pph23_amount',
        'grand_total',
        'terbilang',
        'signer_name',
        'include_signature',
        'include_stamp',
        'footer_text',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice): void {
            if (blank($invoice->uuid)) {
                $invoice->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'invoice_date' => 'date',
            'due_date' => 'date',
            'termin_days' => 'integer',
            'use_ppn' => 'boolean',
            'ppn_rate' => 'float',
            'use_pph23' => 'boolean',
            'pph23_rate' => 'float',
            'subtotal_dpp' => 'integer',
            'ppn_amount' => 'integer',
            'total_tagihan' => 'integer',
            'pph23_amount' => 'integer',
            'grand_total' => 'integer',
            'include_signature' => 'boolean',
            'include_stamp' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return HasMany<InvoiceItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getFormattedInvoiceDateAttribute(): string
    {
        return InvoiceFormattingService::dateLong($this->invoice_date);
    }

    public function getFormattedDueDateAttribute(): string
    {
        return InvoiceFormattingService::dateLong($this->due_date);
    }

    public function getTotalCollieAttribute(): int
    {
        return (int) $this->items->sum('collie');
    }

    public function getTotalWeightKgAttribute(): float
    {
        return (float) $this->items->sum('weight_kg');
    }

    public function getPdfFilenameAttribute(): string
    {
        $sanitized = preg_replace('/[^A-Za-z0-9._-]+/', '-', trim($this->invoice_number)) ?: 'invoice';

        return 'Invoice-'.$sanitized.'.pdf';
    }
}
