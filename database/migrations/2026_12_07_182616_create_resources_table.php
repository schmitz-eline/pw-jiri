<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('type')->default('link');
            $table->string('url');

            $table->uuidMorphs('resourceable');

            $table->foreignUuid('requirement_id')
                ->nullable()
                ->constrained('requirements')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['resourceable_id', 'resourceable_type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
