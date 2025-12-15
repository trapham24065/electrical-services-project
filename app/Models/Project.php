<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{

    use HasFactory;

    protected $fillable
        = [
            'title',
            'slug',
            'summary',
            'content',
            'image',
            'client_name',
            'completion_date',
            'is_active',
        ];

    protected $casts
        = [
            'completion_date' => 'date',
            'is_active'       => 'boolean',
        ];

}
