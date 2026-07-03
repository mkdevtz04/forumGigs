<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('ranking_weights', function (Blueprint $table) {
            $table->id();
            $table->string('factor', 20)->unique();
            $table->decimal('weight', 4, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ranking_weights'); }
};
