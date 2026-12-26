<?php

use App\Enums\InvoiceStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('invoice_number')->unique();
            $table->string('status')->default(InvoiceStatus::BelumLunas->value);
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->text('customer_address');
            $table->string('customer_code')->nullable();
            $table->date('invoice_date');
            $table->unsignedSmallInteger('termin_days')->default(14);
            $table->date('due_date');
            $table->string('company_name')->default('PT. TADULAKO AWAL KREASI');
            $table->string('company_tagline')->default('Logistik cerdas, bisnis lancar');
            $table->text('company_address');
            $table->string('bank_name')->default('Bank Central Asia (BCA)');
            $table->string('bank_account')->default('7327300006');
            $table->string('bank_account_name')->default('TADULAKO AWAL KREASI PT');
            $table->text('payment_note')->nullable();
            $table->boolean('use_ppn')->default(true);
            $table->decimal('ppn_rate', 5, 2)->default(1.10);
            $table->boolean('use_pph23')->default(true);
            $table->decimal('pph23_rate', 5, 2)->default(2.00);
            $table->unsignedBigInteger('subtotal_dpp')->default(0);
            $table->unsignedBigInteger('ppn_amount')->default(0);
            $table->unsignedBigInteger('total_tagihan')->default(0);
            $table->unsignedBigInteger('pph23_amount')->default(0);
            $table->unsignedBigInteger('grand_total')->default(0);
            $table->text('terbilang');
            $table->string('signer_name')->default('itha ( Finance )');
            $table->boolean('include_signature')->default(true);
            $table->boolean('include_stamp')->default(true);
            $table->string('footer_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
