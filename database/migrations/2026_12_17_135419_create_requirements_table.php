<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->string('name');
            $table->string('type')->default('link');
            $table->timestamps();

            $table->unique(['assignment_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};
