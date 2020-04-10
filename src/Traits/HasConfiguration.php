<?php

namespace Rockapps\RkLaravel\Traits;

use Rockapps\RkLaravel\Models\Configuration;

/**
 * Trait Settingable
 * @package Rockapps\RkLaravel\Traits
 *
 */
trait HasConfiguration
{
    public function configuration()
    {
        return $this->morphOne(Configuration::class,'configurable');
    }

    public function saveConfiguration($data, $overwrite = false)
    {
        $config = $this->configuration()->first();
        if ($config) {
            if ($overwrite) {
                $config->data = $data;
            } else {
                $config->data = \array_merge($config->data, $data);
            }
            $config->save();
        } else {
            $config = new Configuration();
            $config->configurable_type = \get_class($this);
            $config->configurable_id = $this->id;
            $config->data = $data;
            $config->save();
        }

        return $config;
    }
}
