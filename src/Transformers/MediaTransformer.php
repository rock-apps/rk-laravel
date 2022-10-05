<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Helpers\Size;

use Spatie\MediaLibrary\Models\Media;

use function get_class;

class MediaTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Media $media
     * @return array
     */
    public function transform(Media $media)
    {
        $urls = [
            'default' => $media->getUrl()
        ];
        foreach ($media['custom_properties'] as $custom_properties) {
            foreach ($custom_properties as $key => $value) {
                if ($value) {
                    $urls[$key] = $media->getUrl($key);
                }
            }
        }
        return [
            '_class' => get_class($media),
            'id' => (int)$media->id,
            'collection_name' => (string)$media->collection_name,
            'order_column' => (string)$media->order_column,
            'url' => $urls,
            'full_url' => $media->getFullUrl(),
            'size' => (integer)$media->size,
            'size_human' => Size::formatBytes($media->size),
            'mime_type' => (string)$media->mime_type,
            "file_name" => (string)$media->file_name,
            "name" => (string)$media->name,
            "created_at" => (string)$media->created_at,
            "updated_at" => (string)$media->updated_at,
        ];
    }
}
