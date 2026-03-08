<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'column_id',
        'tag',
        'tag_color',
        'tag_text',
        'due',
        'priority',
        'assignees'
    ];

    protected $casts = [
        'assignees' => 'array',
    ];
}
