<?php
/**
 * @project electrical-services-project
 * @author  M397
 * @email m397.dev@gmail.com
 * @date    12/12/2025
 * @time    9:30 AM
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

    use HasFactory;

    protected $fillable
        = [
            'title',
            'slug',
            'description',
            'content',
            'image',
            'is_active',
        ];

}
