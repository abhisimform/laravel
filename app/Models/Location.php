<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Location extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'city',
        'state',
        'category',
        'is_home',
        'tile_color',
        'notes',
    ];

    protected $casts = [
        'is_home' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Location $location) {
            if ($location->isDirty('name') || empty($location->slug)) {
                $location->slug = static::generateUniqueSlug($location->name, $location->id);
            }
        });
    }

    public function journeysFrom()
    {
        return $this->hasMany(Journey::class, 'from_location_id');
    }

    public function journeysTo()
    {
        return $this->hasMany(Journey::class, 'to_location_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return collect([$this->name, $this->city])
            ->filter()
            ->join(', ');
    }

    protected static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'location';
        $slug = $baseSlug;
        $counter = 2;

        while (
            static::withTrashed()
                ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
