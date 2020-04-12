<?php
/**
 * Created by PhpStorm.
 * User: erick
 * Date: 08/04/2019
 * Time: 21:26
 */

namespace Rockapps\RkLaravel\Helpers;

use Illuminate\Support\Str;
use MediaUploader;
use Storage;

class Image
{
    /**
     * @param $data64
     * @param $object
     * @param $id
     * @param int $size
     * @param int $quality
     * @return bool|\Plank\Mediable\Media
     */
    public static function storeMediable($data64, $object, $id, $size = 640, $quality = 40)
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
        })->fit(640)->encode('jpg', $quality);

        return $img;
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
