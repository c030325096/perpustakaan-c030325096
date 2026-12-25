<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email');
            $table->string('program_studi', 100);
            $table->string('category', 100);
            $table->string('book_title', 200);
            $table->string('author', 150);
            $table->string('year', 4)->nullable();
            $table->string('isbn_publisher', 100)->nullable();
            $table->text('reason');
            $table->string('status', 30)->default('baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_suggestions');
    }
};
