<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = ['state_id', 'name', 'status'];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function towswift(): HasMany
    {
        return $this->hasMany(TowSwift::class, 'lga');
    }

    public function mediswift(): HasMany
    {
        return $this->hasMany(MediSwift::class);
    }

    public function lcda(): HasMany
    {
        return $this->hasMany(Lcda::class);
    }
}
