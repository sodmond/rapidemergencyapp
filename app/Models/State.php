<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $fillable = ['name', 'status'];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function towswift(): HasMany
    {
        return $this->hasMany(TowSwift::class, 'state_id');
    }

    public function mediswift(): HasMany
    {
        return $this->hasMany(MediSwift::class);
    }
}
