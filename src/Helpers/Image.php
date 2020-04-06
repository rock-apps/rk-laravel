<?php
/**
 * Created by PhpStorm.
 * User: erick
 * Date: 08/04/2019
 * Time: 21:26
 */

namespace Rockapps\RkLaravel\Helpers;

class Image
{
    /**
     * @param $data64
     * @param $object
     * @param $id
     * @return bool|string
     */
    public static function storeB64($data64, $object, $id)
    {
        if (!$data64) return false;

        $imageName = $object . '-' . $id . '-' . date('Ymdhis') . '.jpg';

        $image = $data64;  // your base64 encoded
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace('data:image/jpg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);

        /** @var \Intervention\Image\Image $img */
        $img = \Image::make($image)->resize(640, null, function ($constraint) {
            $constraint->aspectRatio();
        })->fit(640)->encode('jpg', 40);
        $img->save(storage_path("app/upload/images/$imageName"));

        return $imageName;

    }

    public static function removeFromStorage($name)
    {
        $arr = explode('/', $name);
        $name = $arr[count($arr)-1];
        return \Storage::delete("upload/images/$name");
    }

}
