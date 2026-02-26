<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Laravel\Scout\Searchable;
use RomanStruk\ManticoreScoutEngine\Mysql\ManticoreVector;

class SimilarProduct extends Model
{
    use Searchable;

    /**
     * Table name
     *
     * @var sting
     */
    protected $table = 'products';

    /**
     * Get the name of the index associated with the model.
     */
    public function searchableAs(): string
    {
        return config('app.search.indexes.similars.searchableAs');
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        if (! $this->category) {
            return [];
        }

        return [
            'id' => (int) $this->id,
            'projects' => Product::find($this->id)->projects->pluck('id')->toArray() ?? [],
            'title' => (string) $this->title,
            'category_id' => (int) $this->category_id,
            'properties_vector' => new ManticoreVector(...$this->propertyVector),
        ];
    }

    /**
     * Get scout index
     */
    public function scoutIndexMigration(): array
    {
        return config('app.search.indexes.similars.scoutIndexMigration');
    }

    /**
     * Set scout meta data
     */
    public function scoutMetadata(): array
    {
        return [
            'cutoff' => 0
        ];
    }

    /**
     * Get category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get property vector attribute by product properties
     */
    public function getPropertyVectorAttribute(): array
    {
        $knnLength = config('app.search.indexes.similars.knn_length');

        // Create a empty vector
        $collection = Collection::times($knnLength, fn () => 0);

        // Set properties vector to empty vector
        return $collection->replace($this->properties?->toArray())->take($knnLength)->toArray();
    }
}
