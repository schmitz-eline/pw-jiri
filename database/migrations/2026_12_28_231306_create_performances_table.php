<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('participation_id')->unique()->constrained('participations')->cascadeOnDelete();

            $table->decimal('calculated_grade', 4, 2)->nullable();
            $table->decimal('deliberated_grade', 4, 2)->nullable();

            $table->boolean('is_incomplete')->default(true);
            $table->boolean('deliberation_needs_review')->default(false);

            $table->timestamp('calculated_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performances');
    }
};
