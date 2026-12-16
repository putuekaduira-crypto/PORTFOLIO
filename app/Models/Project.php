<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'home_detail',
        'about_detail',
        'projects_detail',
        'contact_detail',
    ];
}