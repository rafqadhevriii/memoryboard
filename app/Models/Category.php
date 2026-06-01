<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; // Sesuaikan dengan namespace package MongoDB kamu

class Category extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'categories';

    protected $fillable = ['name', 'slug'];
}
