<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('implementation_id')->constrained('implementations')->cascadeOnDelete();
            $table->uuidMorphs('evaluator');
            $table->decimal('grade', 4, 2)->nullable();
            $table->text('comment')->nullable();
            $table->boolean('is_not_evaluated')->default(false);

            $table->timestamps();

            $table->unique(['implementation_id', 'evaluator_type', 'evaluator_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
