<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
    'title',
    'client',
    'description',
    'image',
    'link',
    'date_project',
];
}
