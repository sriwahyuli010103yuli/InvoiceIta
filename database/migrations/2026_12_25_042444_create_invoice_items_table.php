<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->date('order_date');
            $table->string('order_number');
            $table->string('customer_label');
            $table->string('customer_receipt_number')->nullable();
            $table->string('origin');
            $table->string('destination');
            $table->unsignedInteger('collie')->default(1);
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->unsignedBigInteger('amount')->default(0);
            $table->unsignedInteger('unbilled_age_days')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
