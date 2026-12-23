<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookRequest extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'approved', 'rejected', 'purchased'];

    protected $fillable = [
        'requester_name',
        'requester_id_number',
        'requester_email',
        'department',
        'book_title',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'reason',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
        ];
    }
}
