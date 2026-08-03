<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrScan extends Model
{
    protected $fillable = [
        'qr_code_id', 'business_id', 'user_id',
        'ip_address', 'user_agent', 'device_type', 'session_token',
    ];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
