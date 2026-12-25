<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->string('year', 4)->nullable();
            $table->string('isbn', 50)->nullable();
            $table->string('category', 100)->nullable();
            $table->string('program_studi', 100)->nullable();
            $table->string('call_number', 50)->nullable();
            $table->string('location', 150)->nullable();
            $table->text('synopsis')->nullable();
            $table->string('cover')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
