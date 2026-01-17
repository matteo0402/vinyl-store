<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        return $this->hasMany(Vinyl::class, 'artist_id');
    }

    public function tracks()
    {
        return $this->belongsToMany(Track::class)
            ->withPivot('role');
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
