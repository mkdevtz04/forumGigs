<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gig_id')->constrained()->restrictOnDelete();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['pending_payment','paid_escrow','delivered','completed','disputed','refunded'])->default('pending_payment');
            $table->decimal('amount', 10, 2);
            $table->text('requirements')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['client_id','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};
