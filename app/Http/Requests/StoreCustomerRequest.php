<?php

namespace App\Http\Requests;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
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
        /** @var Customer|null $customer */
        $customer = $this->route('customer');

        return [
            'code' => ['required', 'string', 'max:60', Rule::unique('customers', 'code')->ignore($customer?->id)],
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'default_termin_days' => ['required', 'integer', 'min:0', 'max:365'],
            'default_ppn_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'default_pph23_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
