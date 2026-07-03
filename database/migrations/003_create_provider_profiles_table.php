<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('provider_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->unsignedInteger('completed_jobs')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0.00);
            $table->decimal('response_rate', 5, 2)->default(0.00);
            $table->decimal('score_jobs', 4, 3)->default(0.000);
            $table->decimal('score_rating', 4, 3)->default(0.000);
            $table->decimal('score_response', 4, 3)->default(0.000);
            $table->decimal('score_location', 4, 3)->default(0.000);
            $table->decimal('score_price', 4, 3)->default(0.000);
            $table->decimal('composite_score', 5, 2)->default(0.00);
            $table->timestamps();
            $table->index('composite_score');
        });
    }
    public function down(): void { Schema::dropIfExists('provider_profiles'); }
};
