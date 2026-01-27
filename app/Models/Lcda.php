<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lcda extends Model
{
    protected $fillable = ['state_id', 'name', 'status'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function towswift(): HasMany
    {
        return $this->hasMany(TowSwift::class, 'lga');
    }

    public function mediswift(): HasMany
    {
        return $this->hasMany(MediSwift::class);
    }
}
