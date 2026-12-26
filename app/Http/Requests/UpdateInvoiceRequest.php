<?php

namespace App\Http\Requests;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Invoice $invoice */
        $invoice = $this->route('invoice');

        return [
            'invoice_number' => ['required', 'string', 'max:120', Rule::unique('invoices', 'invoice_number')->ignore($invoice->id)],
            'status' => ['required', Rule::enum(InvoiceStatus::class)],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_address' => ['required', 'string', 'max:1000'],
            'customer_code' => ['nullable', 'string', 'max:60'],
            'save_customer' => ['nullable', 'boolean'],
            'invoice_date' => ['required', 'date'],
            'termin_days' => ['required', 'integer', 'min:0', 'max:365'],
            'company_name' => ['required', 'string', 'max:255'],
            'company_tagline' => ['required', 'string', 'max:255'],
            'company_address' => ['required', 'string', 'max:1000'],
            'bank_name' => ['required', 'string', 'max:255'],
            'bank_account' => ['required', 'string', 'max:100'],
            'bank_account_name' => ['required', 'string', 'max:255'],
            'payment_note' => ['nullable', 'string', 'max:1000'],
            'use_ppn' => ['nullable', 'boolean'],
            'ppn_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'use_pph23' => ['nullable', 'boolean'],
            'pph23_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'terbilang_override' => ['nullable', 'string', 'max:1000'],
            'signer_name' => ['required', 'string', 'max:255'],
            'include_signature' => ['nullable', 'boolean'],
            'include_stamp' => ['nullable', 'boolean'],
            'footer_text' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.order_date' => ['required', 'date'],
            'items.*.order_number' => ['required', 'string', 'max:120'],
            'items.*.customer_label' => ['required', 'string', 'max:255'],
            'items.*.customer_receipt_number' => ['nullable', 'string', 'max:255'],
            'items.*.origin' => ['required', 'string', 'max:120'],
            'items.*.destination' => ['required', 'string', 'max:120'],
            'items.*.collie' => ['required', 'integer', 'min:0'],
            'items.*.weight_kg' => ['required', 'numeric', 'min:0'],
            'items.*.amount' => ['required', 'integer', 'min:0'],
            'items.*.unbilled_age_days' => ['nullable', 'integer', 'min:0', 'max:3650'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'invoice_number.required' => 'Nomor invoice wajib diisi.',
            'invoice_number.unique' => 'Nomor invoice sudah digunakan. Gunakan nomor lain.',
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_address.required' => 'Alamat pelanggan wajib diisi.',
            'items.required' => 'Minimal harus ada 1 baris order pada invoice.',
            'items.min' => 'Minimal harus ada 1 baris order pada invoice.',
        ];
    }
}
