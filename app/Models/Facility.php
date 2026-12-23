<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'capacity',
        'location',
        'image',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_available' => 'boolean',
        ];
    }
}
