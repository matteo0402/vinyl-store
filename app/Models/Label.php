<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Label extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'label_id';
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
            'label_id',
            'label_id'
        );
    }
}
