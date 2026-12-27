<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('participations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignUuid('exam_id')->constrained('exams')->onDelete('cascade');
            $table->string('role');
            $table->timestamp('submissions_validated_at')->nullable();

            $table->timestamps();

            $table->unique(['contact_id', 'exam_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participations');
    }
};
