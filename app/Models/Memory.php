<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Memory extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'memories';

    protected $fillable = [
        'title',
        'content',
        'image_url',
        'category',
        'status',
        'location', // Tambahan baru
        'tags',     // Tambahan baru (untuk simpan list teman)
        'created_at'
    ];

    // Otomatis ubah data tags/teman menjadi array saat diambil dari MongoDB
    protected $casts = [
        'tags' => 'array',
    ];
}
