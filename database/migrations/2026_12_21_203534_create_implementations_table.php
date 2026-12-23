<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('implementations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('participation_id')->constrained('participations')->cascadeOnDelete();
            $table->foreignUuid('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->boolean('is_exempt')->default(false);
            $table->timestamps();

            $table->unique(['participation_id', 'assignment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementations');
    }
};
