<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
    'organization',
    'role',
    'duration',
    'description',
    'certificate',
];
}
