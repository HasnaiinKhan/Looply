<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'business_id', 'user_id', 'branch_id', 'qr_code_id', 'verified_by',
        'spend_amount', 'points_earned', 'stamps_earned',
        'status', 'verification_method', 'notes', 'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'spend_amount' => 'decimal:2',
            'visited_at'   => 'datetime',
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

    public function branch()
    {
        return $this->belongsTo(BusinessBranch::class, 'branch_id');
    }

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
