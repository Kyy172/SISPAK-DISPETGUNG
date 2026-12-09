<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('diagnosis_histories', function (Blueprint $table) {
            $table->id();
            $table->string('selected_codes');
            $table->json('selected_symptoms');
            $table->foreignId('top_disease_id')->nullable()->constrained('diseases')->nullOnDelete();
            $table->string('top_disease_name');
            $table->decimal('top_cf_percentage', 6, 2);
            $table->json('calculations');
            $table->timestamp('diagnosed_at');
            $table->timestamps();

            $table->index('diagnosed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosis_histories');
    }
};
