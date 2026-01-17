<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'tag_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['name'];

    public function vinyls()
    {
        return $this->belongsToMany(Vinyl::class,
            'tag_vinyl',
            'tag_id',
            'vinyl_id'
        );
    }
}
