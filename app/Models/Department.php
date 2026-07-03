<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = ['name', 'code', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function originJobOrders(): HasMany
    {
        return $this->hasMany(JobOrder::class, 'origin_department_id');
    }

    public function destinationJobOrders(): HasMany
    {
        return $this->hasMany(JobOrder::class, 'destination_department_id');
    }
}
