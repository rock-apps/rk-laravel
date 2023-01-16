<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\ObjectOption;

trait HasObjectConfigOptions
{

    public function syncObjectConfigOptions(array $opts, string $option_name): self
    {
        $opts = $this->prepareConfigOptionsIds($opts);

        $this->objectOptions()
            ->where('option_name', $option_name)
            ->delete();

        foreach ($opts as $opt) {
            ObjectOption::create([
                'config_option_id' => $opt,
                'object_id' => $this->id,
                'object_type' => self::class,
                'option_name' => $option_name,
            ]);
        }

        return $this;
    }

    /**
     * Prepare category IDs.
     *
     * @param array|null $options
     *
     * @return array
     */
    protected function prepareConfigOptionsIds(array $options = null): array
    {
        if (!$options) {
            return [];
        }
        $arr = [];
        foreach ($options as $category) {
            if (is_numeric($category)) {
                $arr[] = $category;
            } elseif (isset($options[0]['id'])) {
                $arr[] = $category['id'];
            } elseif ($options[0] instanceof ConfigOption) {
                $arr[] = $category->id;
            } else {
                throw new ResourceException('Config Option inválida');
            }
        }
        return $arr;
    }

    public function objectOptions(): MorphMany
    {
        return $this->morphMany(ObjectOption::class, 'object');
    }

    /**
     * @param string $option_name
     * @return Collection|ConfigOption[]
     */
    public function getConfigOptionByObjectOptionName(string $option_name): Collection
    {
        $ids = $this->objectOptions()
            ->where('option_name', $option_name)
            ->get()
            ->pluck('config_option_id');

        return ConfigOption::whereIn('id', $ids)->get();
    }


    public function scopeWithAllObjectConfigOptions(
        Builder $builder,
        array $objectConfigOptions = [],
        string $option_name = null
    ): Builder {
        $objectConfigOptions = $this->prepareConfigOptionsIds($objectConfigOptions);

        collect($objectConfigOptions)->each(function ($id) use ($builder) {
            $builder->whereHas('objectOptions', function (Builder $builder) use ($id) {
                return $builder->where('config_option_id', $id);
            });
        });

        if ($option_name) {
            $builder->where('option_name', $option_name);
        }

        return $builder;
    }

    public function scopeWithAnyObjectConfigOptions(
        Builder $builder,
        array $objectConfigOptions = [],
        string $option_name = null
    ): Builder {
        $objectConfigOptions = $this->prepareConfigOptionsIds($objectConfigOptions);

        if ($option_name) {
            $builder->where('option_name', $option_name);
        }

        return $builder->whereHas('objectOptions', function (Builder $builder) use ($objectConfigOptions) {
            return $builder->whereIn('config_option_id', $objectConfigOptions);
        });
    }


    public function hasAnyObjectConfigOptions(array $objectConfigOptions = [], string $option_name = null): bool
    {
        return $this->hasObjectConfigOptions($objectConfigOptions, $option_name);
    }

    public function hasObjectConfigOptions(array $objectConfigOptions = [], string $option_name = null): bool
    {
        $objectConfigOptions = $this->prepareCategoryIds($objectConfigOptions);

        return !$this->objectOptions()
            ->when($option_name, function (Builder $q) use ($option_name) {
                return $q->where('option_name', $option_name);
            })
            ->pluck('id')->intersect($objectConfigOptions)->isEmpty();
    }

    public function hasAllObjectConfigOptions(array $objectConfigOptions = [], string $option_name = null): bool
    {
        $objectConfigOptions = $this->prepareCategoryIds($objectConfigOptions);

        return collect($objectConfigOptions)->diff(
            $this->objectOptions()
                ->when($option_name, function (Builder $q) use ($option_name) {
                    return $q->where('option_name', $option_name);
                })
                ->pluck('id')
        )->isEmpty();
    }

}
