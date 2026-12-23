<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('implementation_id')->constrained('implementations')->cascadeOnDelete();
            $table->foreignUuid('requirement_id')->constrained('requirements')->cascadeOnDelete();
            $table->boolean('is_missing')->default(false);
            $table->timestamps();

            $table->unique(['implementation_id', 'requirement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
