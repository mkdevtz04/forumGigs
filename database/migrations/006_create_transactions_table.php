<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('msisdn', 15);
            $table->string('reference', 100)->unique()->comment('PalmPesa order_id - idempotency key');
            $table->string('channel', 30)->nullable()->comment('AIRTELMONEY, MPESA etc - from callback');
            $table->enum('type', ['payment','refund'])->default('payment');
            $table->enum('status', ['pending','success','failed'])->default('pending');
            $table->decimal('amount', 10, 2);
            $table->json('callback_payload')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('transactions'); }
};
