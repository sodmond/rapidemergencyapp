<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediSwift extends Model
{
    protected $fillable = [
        'hospital_name', 'emergency_phone', 'hospital_email', 'team_name',
        'team_phone', 'state_id', 'city_id', 'address', 'agreement'
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function lcda(): BelongsTo
    {
        return $this->belongsTo(Lcda::class);
    }
}
