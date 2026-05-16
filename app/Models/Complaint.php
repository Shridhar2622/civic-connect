<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Complaint extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'complaints';

    protected $fillable = [
        'title',
        'description',
        'category',
        'location',
        'status',
        'progress',
        'user_id',
        'assigned_to',
        'timeline',
        'comments',
    ];

    protected $casts = [
        'location' => 'array',
        'timeline' => 'array',
        'comments' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'assigned_to', '_id');
    }
}
