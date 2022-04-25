<?php

namespace Rockapps\RkLaravel\Traits;

use Spatie\MediaLibrary\Models\Media;

/**
 * Trait HasAddress
 * @package Rockapps\RkLaravel\Traits
 *
 */
trait RegisterMediaConversion
{

    /**
     * @param Media|null $media
     * @throws \Spatie\Image\Exceptions\InvalidManipulation
     */
    public function registerMediaConversions(Media $media = null)
    {
        $this->addMediaConversion('thumb')
            ->keepOriginalImageFormat()
            ->width(640)
//            ->height(232)
            ->sharpen(10);

        $this->addMediaConversion('cover')
            ->keepOriginalImageFormat()
            ->width(1280)
            ->sharpen(10);
    }
}
