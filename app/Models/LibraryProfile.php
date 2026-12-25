<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_title', 'hero_description', 'greeting_name', 'greeting_title', 'greeting_body', 'greeting_photo',
        'vision', 'mission', 'address', 'phone', 'email', 'service_hours_weekdays', 'service_hours_saturday',
        'service_hours_sunday', 'instagram', 'youtube',
    ];

    public function missionItems(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->mission))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
