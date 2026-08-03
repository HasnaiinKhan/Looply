<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessStaff extends Model
{
    use SoftDeletes;

    protected $table = 'business_staff';

    protected $fillable = ['business_id', 'user_id', 'branch_id', 'role', 'permissions', 'is_active', 'joined_at'];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
            'is_active'   => 'boolean',
            'joined_at'   => 'datetime',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(BusinessBranch::class, 'branch_id');
    }

    public function hasPermission(string $permission): bool
    {
        if (! $this->permissions) {
            return false;
        }
        return in_array($permission, $this->permissions, true);
    }
}
