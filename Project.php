<?php

namespace App\Models;

use App\Service\RobotsTxtService;
use App\Traits\ScopeOfSlugTrait;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use CrudTrait,
        HasFactory,
        ScopeOfSlugTrait,
        Sluggable,
        SoftDeletes;

    /**
     * Table name
     *
     * @var sting
     */
    protected $table = 'projects';

    /**
     * Guarded fields
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Get the route key for the model.
     *
     * @codeCoverageIgnore
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Return the sluggable configuration array for this model.
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
                'unique' => true,
                'includeTrashed' => true,
            ],
        ];
    }

    /**
     * Get categories
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Get articles
     */
    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'projectable');
    }
    
    /**
     * Get products
     */
    public function products(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'projectable')->using(Projectable::class);
    }

    /**
     * Get statuses
     */
    public function statuses(): MorphToMany
    {
        return $this->morphedByMany(Status::class, 'projectable');
    }

    /**
     * Get vendors
     */
    public function vendors(): MorphToMany
    {
        return $this->morphedByMany(Vendor::class, 'projectable');
    }

    /**
     * Scope of title
     */
    public function scopeOfTitle(
        Builder $builder,
        string $title,
    ): Builder {
        return $builder->where('title', $title);
    }

    /**
     * Boot model
     */
    public static function boot()
    {
        parent::boot();

        static::deleting(function (Project $project) {
            app(RobotsTxtService::class)->setProject($project)->deleteDirectory();
        });
    }
}
