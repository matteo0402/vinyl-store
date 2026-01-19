<?php

namespace App\Models;

use Database\Factories\VinylFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $vinyl_id
 * @property string $artist_id
 * @property string $label_id
 *
 * @property string $title
 * @property string $description
 * @property string|null $image_url
 * @property string $slug
 *
 * @property '7'|'10'|'12' $size
 * @property '33'|'45'|'78' $speed
 * @property int $vinyl_count
 * @property string $condition
 *
 * @property string $price
 * @property int|null $release_year
 * @property string|null $catalog_number
 * @property string|null $country
 *
 * @property int $stock
 * @property array|null $extras
 *
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Artist $artist
 * @property-read Label $label
 * @property-read Collection<int, Track> $tracks
 * @property-read Collection<int, Tag> $tags
 */
class Vinyl extends Model
{
    /** @use HasFactory<VinylFactory> */
    use HasFactory, HasUuids;

    protected $primaryKey = 'vinyl_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'artist_id',
        'label_id',
        'title',
        'description',
        'image_url',
        'slug',
        'size',
        'speed',
        'vinyl_count',
        'condition',
        'price',
        'release_year',
        'catalog_number',
        'country',
        'stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'vinyl_count' => 'integer',
        'stock' => 'integer',
        'extras' => 'array',
    ];

    public function artist(): BelongsTo
    {
        return $this->belongsTo(
            Artist::class,
            'artist_id',
            'artist_id'
        );
    }

    public function label(): BelongsTo
    {
        return $this->belongsTo(
            Label::class,
            'label_id',
            'label_id'
        );
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class, 'vinyl_id')
            ->orderBy('side')
            ->orderBy('position');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'tag_vinyl',        // pivot table
            'vinyl_id',         // foreign key on pivot
            'tag_id'            // related key on pivot
        );
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['size'] ?? null, fn ($q, $size) =>
            $q->where('size', $size)
            )
            ->when($filters['speed'] ?? null, fn ($q, $speed) =>
            $q->where('speed', $speed)
            )
            ->when($filters['condition'] ?? null, fn ($q, $condition) =>
            $q->where('condition', $condition)
            )
            ->when($filters['price_min'] ?? null, fn ($q, $min) =>
            $q->where('price', '>=', $min)
            )
            ->when($filters['price_max'] ?? null, fn ($q, $max) =>
            $q->where('price', '<=', $max)
            )
            ->when($filters['artist_id'] ?? null, fn ($q, $artistId) =>
            $q->where('artist_id', $artistId)
            )
            ->when($filters['label_id'] ?? null, fn ($q, $labelId) =>
            $q->where('label_id', $labelId)
            );
    }

    protected static function booted(): void
    {
        static::creating(function ($vinyl) {
            if (empty($vinyl->slug)) {
                $vinyl->slug = str($vinyl->title)->slug();
            }
        });
    }

}
