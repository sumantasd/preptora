<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'slide_order',
        'theme',
        'badge',
        'headline',
        'supporting_text',
        'image_path',
        'primary_button_text',
        'primary_button_url',
        'secondary_button_text',
        'secondary_button_url',
        'features',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'slide_order' => 'integer',
            'is_active' => 'boolean',
            'features' => 'array',
        ];
    }
}
