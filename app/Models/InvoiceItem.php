<?php

namespace App\Models;

use App\Services\InvoiceFormattingService;
use Database\Factories\InvoiceItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    /** @use HasFactory<InvoiceItemFactory> */
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'sort_order',
        'order_date',
        'order_number',
        'customer_label',
        'customer_receipt_number',
        'origin',
        'destination',
        'collie',
        'weight_kg',
        'amount',
        'unbilled_age_days',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'order_date' => 'date',
            'collie' => 'integer',
            'weight_kg' => 'float',
            'amount' => 'integer',
            'unbilled_age_days' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function getFormattedOrderDateAttribute(): string
    {
        return InvoiceFormattingService::dateShort($this->order_date);
    }

    public function getResolvedAgeDaysAttribute(): int
    {
        if ($this->unbilled_age_days !== null) {
            return $this->unbilled_age_days;
        }

        if ($this->invoice?->invoice_date === null) {
            return 0;
        }

        return (int) max(0, $this->order_date->startOfDay()->diffInDays($this->invoice->invoice_date->startOfDay(), false));
    }
}
