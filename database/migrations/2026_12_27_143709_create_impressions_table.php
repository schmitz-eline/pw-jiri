<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impressions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('participation_id')->constrained('participations')->cascadeOnDelete();
            $table->uuidMorphs('evaluator');
            $table->decimal('grade', 4, 2)->nullable();
            $table->text('comment')->nullable();

            $table->timestamps();

            $table->unique(['participation_id', 'evaluator_type', 'evaluator_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impressions');
    }
};
