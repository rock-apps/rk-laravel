<?php

namespace Rockapps\RkLaravel\Transformers;


use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\Media;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\HasCategories;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class TransformerBase extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param HasMediaTrait|HasMedia|ModelBase $object
     * @return array
     */
    public function transformMedias($object, $first_id = null)
    {
        if(!($object instanceof HasMedia)) return null;

        $medias = collect([]);
        foreach ($object->media as $media) {
            $transformer = MediaTransformer::class;
            $medias->add(fractal($media, new $transformer())->toArray()['data']);
        }

        $first = $medias->filter(function ($item) use ($first_id) {
            return $item['id'] === $first_id;
        })->first();

        if ($first) {
            $others = $medias->reject(function ($item) use ($first_id) {
                return $item['id'] === $first_id;
            });
            $medias = $others->prepend($first);
        }

        return $medias->toArray();
    }

    /**
     * A Fractal transformer.
     *
     * @param HasCategories $object
     * @return array
     */
    public function transformCategories($object)
    {
        return $object->categories->map(function ($cat) {
            return $cat->transform();
        });
    }


}
