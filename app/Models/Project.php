<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',
        'focus',
        'scope',
        'partners',
        'location',
        'duration',
        'issues' ,
        'author',
        'content' ,
        'p_image',
   
       ];
}
