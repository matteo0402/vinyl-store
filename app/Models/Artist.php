<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Artist extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'artist_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function vinyls()
    {
        return $this->hasMany(
            Vinyl::class,
            'artist_id',
            'artist_id'
        );
    }

    public function tracks(): BelongsToMany
    {
        return $this->belongsToMany(
            Track::class,
            'artist_track',
            'artist_id',
            'track_id'
        )->withPivot('role');
    }

    protected static function booted(): void
    {
        static::creating(function ($artist) {
            if (empty($artist->slug)) {
                $artist->slug = str($artist->name)->slug();
            }
        });
    }
}
