<?php

namespace Rockapps\RkLaravel\Traits;

use ArrayAccess;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection as BaseCollection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Variant;

/**
 * Trait HasCategory
 * @package Rockapps\RkLaravel\Traits
 *
 */
trait HasCategories
{

    /**
     * Boot the categorizable trait for the model.
     *
     * @return void
     */
    public static function bootCategorizable(): void
    {
        static::deleted(function (self $model) {
            $model->categories()->detach();
        });
    }

    /**
     * Register a deleted model event with the dispatcher.
     *
     * @param Closure|string $callback
     *
     * @return void
     */
    abstract public static function deleted($callback);

    /**
     * Get all attached categories to the model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany
     */
    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable', 'categorizable', 'categorizable_id', 'category_id')
            ->withTimestamps();
    }

    /**
     * Define a polymorphic many-to-many relationship.
     *
     * @param string $related
     * @param string $name
     * @param string $table
     * @param string $foreignPivotKey
     * @param string $relatedPivotKey
     * @param string $parentKey
     * @param string $relatedKey
     * @param bool $inverse
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany
     */
    abstract public function morphToMany(
        $related,
        $name,
        $table = null,
        $foreignPivotKey = null,
        $relatedPivotKey = null,
        $parentKey = null,
        $relatedKey = null,
        $inverse = false
    );

    /**
     * Attach the given category(ies) to the model.
     *
     * @param int|string|array|ArrayAccess|\Rockapps\RkLaravel\Models\Category $categories
     *
     * @return void
     */
    public function setCategoriesAttribute($categories): void
    {
        static::saved(function (self $model) use ($categories) {
            $model->syncCategories($categories);
        });
    }

    /**
     * Register a saved model event with the dispatcher.
     *
     * @param Closure|string $callback
     *
     * @return void
     */
//    abstract public static function saved($callback);

    /**
     * Sync model categories.
     *
     * @param mixed|array|Collection $categories
     * @param bool $detaching
     *
     * @return $this
     */
    public function syncCategories($categories, bool $detaching = true): self
    {
        $categories = $this->prepareCategoryIds($categories);

        if ($categories instanceof BaseCollection) {
            $categories = $categories->toArray();
        }
        // Check if category can be attached
        if (array_key_exists('id', $categories)) {
            $category = Category::findOrFail($categories['id']);

            // A variante é uma exceção e pode ser vinculada
            if (get_class($this) !== Variant::class && $category->model_type !== get_class($this)) {
                throw new ResourceException('Esta categoria não pode ser utilizada com este objeto');
            }
        } else {
            foreach ($categories as $category_id) {
                if (is_array($category_id) && array_key_exists('id', $category_id)) {
                    $category = Category::findOrFail($category_id['id']);
                } else {
                    $category = Category::findOrFail($category_id);
                }

                // A variante é uma exceção e pode ser vinculada
                if (get_class($this) !== Variant::class && $category->model_type !== get_class($this)) {
                    throw new ResourceException('Esta categoria não pode ser utilizada com este objeto');
                }
            }
        }

        // Sync model categories
        $this->categories()->sync($categories, $detaching);
        return $this;
    }

    /**
     * Prepare category IDs.
     *
     * @param mixed $categories
     *
     * @return array
     */
    protected function prepareCategoryIds($categories): array
    {
        // Find categories by their ids
        if (is_numeric($categories) || (is_array($categories) && is_numeric(Arr::first($categories)))) {
            return array_map('intval', (array)$categories);
        }

        // Se for array, extrair as keys
        if (is_array($categories) && isset($categories[0]['id'])) {
            $cats = [];
            foreach ($categories as $category) {
                $cats[] = $category['id'];
            }
            return (array)$cats;
        }
        // Convert collection to plain array
        if ($categories instanceof BaseCollection && is_string($categories->first())) {
            $categories = $categories->toArray();
        }

// Find categories by their slugs
        if (is_string($categories) || (is_array($categories) && is_string(Arr::first($categories)))) {
            $categories = Category::whereIn('slug', (array)$categories)->get()->pluck('id');
        }

        if ($categories instanceof Model) {
            return [$categories->getKey()];
        }

        if ($categories instanceof Collection) {
            return $categories->modelKeys();
        }

        if ($categories instanceof BaseCollection) {
            return $categories->toArray();
        }

        return (array)$categories;
    }

    /**
     * Scope query with all the given categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $builder
     * @param mixed $categories
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithAllCategories(Builder $builder, $categories): Builder {
        $categories = $this->prepareCategoryIds($categories);

        collect($categories)->each(function ($category) use ($builder) {
            $builder->whereHas('categories', function (Builder $builder) use ($category) {
                return $builder->where('categorizable.category_id', $category);
            });
        });

        return $builder;
    }

    /**
     * Scope query with any of the given categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $builder
     * @param mixed $categories
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithCategories(Builder $builder, $categories): Builder {

        return $this->scopeWithAnyCategories($builder, $categories);
    }

    /**
     * Scope query with any of the given categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $builder
     * @param mixed $categories
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithAnyCategories(Builder $builder, $categories): Builder
    {
        $categories = $this->prepareCategoryIds($categories);

        return $builder->whereHas('categories', function (Builder $builder) use ($categories) {
            return $builder->whereIn('categorizable.category_id', $categories);
        });
    }

    /**
     * Scope query without any of the given categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $builder
     * @param mixed $categories
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithoutCategories(Builder $builder, $categories): Builder {
        $categories = $this->prepareCategoryIds($categories);

        return $builder->whereDoesntHave('categories', function (Builder $builder) use ($categories) {
            $builder->whereIn('categorizable.category_id', $categories);
        });
    }

    /**
     * Scope query without any categories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $builder
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithoutAnyCategories(Builder $builder): Builder {
        return $builder->doesntHave('categories');
    }

    /**
     * Determine if the model has any the given categories.
     *
     * @param mixed $categories
     *
     * @return bool
     */
    public function hasAnyCategories($categories): bool {
        return $this->hasCategories($categories);
    }

    /**
     * Determine if the model has any of the given categories.
     *
     * @param mixed $categories
     *
     * @return bool
     */
    public function hasCategories($categories): bool {
        $categories = $this->prepareCategoryIds($categories);

        return !$this->categories->pluck('id')->intersect($categories)->isEmpty();
    }

    /**
     * Determine if the model has all of the given categories.
     *
     * @param mixed $categories
     *
     * @return bool
     */
    public function hasAllCategories($categories): bool {
        $categories = $this->prepareCategoryIds($categories);

        return collect($categories)->diff($this->categories->pluck('id'))->isEmpty();
    }

    /**
     * Attach model categories.
     *
     * @param mixed|array|Collection $categories
     *
     * @return $this
     */
    public function attachCategories($categories): self
    {
        return $this->syncCategories($categories, false);
    }

    /**
     * Detach model categories.
     *
     * @param mixed $categories
     *
     * @return $this
     */
    public function detachCategories($categories = null): self
    {
        $categories = !is_null($categories) ? $this->prepareCategoryIds($categories) : null;

        // Sync model categories
        $this->categories()->detach($categories);

        return $this;
    }
}
