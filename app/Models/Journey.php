<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Journey extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'travel_date',
        'departure_time',
        'arrival_time',
        'from_location_id',
        'to_location_id',
        'transport_type',
        'transport_class',
        'payment_mode',
        'amount',
        'distance_km',
        'notes',
        'is_destination_day',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'amount' => 'decimal:2',
        'is_destination_day' => 'boolean',
    ];

    public function fromLocation()
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation()
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function getRouteLabelAttribute(): string
    {
        return ($this->fromLocation?->name ?? 'Unknown')
            . ' -> '
            . ($this->toLocation?->name ?? 'Unknown');
    }
}
