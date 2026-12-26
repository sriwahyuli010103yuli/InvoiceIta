<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::query()->updateOrCreate(
            ['code' => 'CUST-007'],
            [
                'name' => 'PT PANCARAN ENERGI TRANSPORTASI',
                'short_name' => 'PT PANCARAN ENERGI TRANSPORTASI',
                'address' => 'Jl. Tanah Merdeka No.20A, Kali Baru, Kec. Cilincing, Jkt Utara, Daerah Khusus Ibukota Jakarta 14110',
                'default_termin_days' => 14,
                'default_ppn_rate' => 1.10,
                'default_pph23_rate' => 2.00,
            ],
        );
    }
}
