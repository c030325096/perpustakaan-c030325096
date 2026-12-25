<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'program_studi', 'category', 'book_title', 'author', 'year', 'isbn_publisher', 'reason', 'status',
    ];
}
