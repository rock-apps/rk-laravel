<?php

namespace Rockapps\RkLaravel\Helpers;

use Illuminate\Support\Str;
use MediaUploader;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Storage;

class Image
{
    /**
     * @param $data64
     * @param HasMedia $object
     * @param $object_name
     * @param string $collection
     * @param int $size
     * @param int $quality
     * @param string $suffix
     * @return bool|\Spatie\MediaLibrary\Models\Media
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig
     */
    public static function storeMediable($data64, HasMedia $object, $object_name, $collection = 'default', $size = 640, $quality = 40, $suffix = 'jpg')
    {
        /** @var \Intervention\Image\Image $img */
        $img = self::convertB64($data64, $size, $quality);
        if (!$img) return false;

        $uniq = str_replace('.', '', microtime(true));
        $imageName = $object_name . '-' . $object->id . '-' . date('Ymdhis') . '-' . (string) Str::uuid() . '.' . $suffix;

        // Salva o arquivo temporariamente
        $img->save(storage_path($imageName));

        /*
         * Não utilizei o addMediaFromBase64 pois está dando um erro no GD para converter o PNG.
         * Caso utilize em conjunto com o withResponsiveImages
         */
        return $object
            ->addMedia($img->basePath())
//            ->addMediaFromBase64($data64)
//            ->withResponsiveImages() // Não está funcionando para testes
            ->setName($imageName)
            ->setFileName($imageName)
            ->toMediaCollection($collection);
    }

    /**
     * @param $data64
     * @param int $size
     * @param int $quality
     * @return bool|string
     */
    public static function convertB64($data64, $size = 640, $quality = 40)
    {
        if (!$data64) return false;

        $image = $data64;  // your base64 encoded
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace('data:image/jpg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);

        /** @var \Intervention\Image\Image $img */
        $img = \Image::make($image)->resize($size, null, function ($constraint) {
            $constraint->aspectRatio();
        })->fit(640)->encode('png', $quality);

        return $img;
    }

    /**
     * @param $data64
     * @param $object
     * @param $id
     * @param int $size
     * @param int $quality
     * @return bool|\Plank\Mediable\Media
     */
    public static function storeMediableOLD($data64, $object, $id, $size = 640, $quality = 40)
    {
        /** @var \Intervention\Image\Image $img */
        $img = self::convertB64($data64, $size, $quality);
        if (!$img) return false;

        $uniq = str_replace('.', '', microtime(true));
        $imageName = $object . '-' . $id . '-' . date('Ymdhis') . '-' . $uniq;

        return MediaUploader::fromString($img)
            ->useFilename($imageName)
            ->toDirectory(Str::slug(env('APP_NAME')) . '/' . $object)
            ->upload();
    }

    /**
     * @param $data64
     * @param $object
     * @param $id
     * @return bool|string
     */
    public static function storeB64($data64, $object, $id)
    {
        /** @var \Intervention\Image\Image $img */
        $img = self::convertB64($data64);

        $uniq = str_replace('.', '', microtime(true));
        $imageName = $object . '-' . $id . '-' . date('Ymdhis') . '-' . $uniq . '.jpg';

        $img->save(storage_path("app/upload/images/$imageName"));

        return $imageName;

    }

    public static function removeFromStorage($name)
    {
        $arr = explode('/', $name);
        $name = $arr[count($arr) - 1];
        return Storage::delete("upload/images/$name");
    }

}
