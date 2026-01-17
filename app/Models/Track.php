<?php

namespace App\Models;

use Database\Factories\TrackFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    /** @use HasFactory<TrackFactory> */
    use HasFactory, HasUuids;

    protected $primaryKey = 'track_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'vinyl_id',
        'title',
        'side',
        'position',
        'duration_seconds',
    ];

    public function vinyl()
    {
        return $this->belongsTo(Vinyl::class, 'vinyl_id');
    }

    public function artists()
    {
        return $this->belongsToMany(Artist::class)
            ->withPivot('role');
    }
}
