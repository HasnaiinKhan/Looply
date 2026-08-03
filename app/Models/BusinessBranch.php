<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessBranch extends Model
{
    use SoftDeletes;

    protected $fillable = ['business_id', 'name', 'address', 'city', 'phone', 'is_primary', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'is_active'  => 'boolean',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function staff()
    {
        return $this->hasMany(BusinessStaff::class, 'branch_id');
    }

    public function qrCodes()
    {
        return $this->hasMany(QrCode::class, 'branch_id');
    }

    public function visits()
    {
        return $this->hasMany(Visit::class, 'branch_id');
    }
}
