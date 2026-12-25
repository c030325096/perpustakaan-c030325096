<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'author', 'publisher', 'year', 'isbn', 'category', 'program_studi',
        'call_number', 'location', 'synopsis', 'cover', 'stock', 'total', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'total' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->stock > 0 ? 'Tersedia' : 'Dipinjam';
    }
}
