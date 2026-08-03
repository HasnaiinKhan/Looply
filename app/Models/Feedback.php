<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = [
        'business_id', 'user_id', 'visit_id', 'branch_id',
        'rating', 'comment', 'is_public', 'business_reply', 'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'is_public'   => 'boolean',
            'replied_at'  => 'datetime',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }
}
