<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120)->nullable();
            $table->text('body');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('author', 80)->nullable();
            $table->string('source', 160)->nullable();
            $table->enum('tone', ['grounding', 'reflective', 'challenging'])->default('grounding');
            $table->boolean('is_original')->default(false);
            $table->unsignedSmallInteger('length');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
            $table->index('tone');
            $table->index('is_original');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
