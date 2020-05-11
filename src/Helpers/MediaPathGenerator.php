<?php

namespace Rockapps\RkLaravel\Helpers;

use Illuminate\Support\Str;
use Spatie\MediaLibrary\Models\Media;

class MediaPathGenerator implements \Spatie\MediaLibrary\PathGenerator\PathGenerator
{
    public function getPathForConversions(Media $media): string
    {
        return $this->getPath($media) . 'conversions/';
    }

    public function getPath(\Spatie\MediaLibrary\Models\Media $media): string
    {
        $class = get_class($media->model);
        $model_elements = explode('\\', $class);
        $model = $model_elements[count($model_elements) - 1];
        return Str::slug(Str::lower($model)) . '/' . $media->id . '/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getPath($media) . 'responsive/';
    }
}
