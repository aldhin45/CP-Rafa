<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
    'name',
    'email',
    'photo_profile',
    'about_me',
    'linkedin_link',
    'github_link',
    'cv_file',
];
}
