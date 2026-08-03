<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QrCode extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_id', 'branch_id', 'name', 'code', 'url',
        'type', 'description', 'total_scans', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function branch()
    {
        return $this->belongsTo(BusinessBranch::class, 'branch_id');
    }

    public function scans()
    {
        return $this->hasMany(QrScan::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function getScanUrlAttribute(): string
    {
        return url('/scan/' . $this->code);
    }
}
