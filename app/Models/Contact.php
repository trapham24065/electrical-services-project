<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{

    use HasFactory;

    protected $fillable
        = [
            'first_name',
            'last_name',
            'phone',
            'email',
            'message',
            'is_read',
        ];

    protected $casts
        = [
            'is_read' => 'boolean',
        ];

}
