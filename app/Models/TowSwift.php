<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TowSwift extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'phone_alt', 'state', 'city', 'vehicle_plate_no', 'vehicle_image'
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'lga');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function lcda(): BelongsTo
    {
        return $this->belongsTo(Lcda::class);
    }
}
