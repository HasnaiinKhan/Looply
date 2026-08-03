<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_id', 'name', 'message', 'type', 'trigger', 'channel',
        'target_segment', 'bonus_points', 'coupon_code',
        'status', 'scheduled_at', 'sent_at',
        'recipient_count', 'delivered_count',
    ];

    protected function casts(): array
    {
        return [
            'target_segment' => 'array',
            'scheduled_at'   => 'datetime',
            'sent_at'        => 'datetime',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function recipients()
    {
        return $this->hasMany(CampaignRecipient::class);
    }
}
