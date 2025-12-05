<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeAbout extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'description',
        'desc',
        'short_desc',
        'long_desc',
    ];
}
