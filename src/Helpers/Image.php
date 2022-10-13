<?php

namespace Rockapps\RkLaravel\Helpers;

use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;

class Image
{
    public static function storeMediableFromUrl(
        $url,
        HasMedia $object,
        $collection = 'default',
        $extension = null,
        $name = null,
        $width = null,
        $height = null,
        $sharpen = null
    ) {
        $data64 = self::getImageBase64FromUrl($url);
        return self::storeMediable($data64, $object, $collection, $extension, $name, $width, $height, $sharpen);
    }

    public static function storeMediableFromPath(
        $path,
        HasMedia $object,
        $collection = 'default',
        $extension = null,
        $name = null,
        $width = null,
        $height = null,
        $sharpen = null
    ) {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        return self::storeMediable($base64, $object, $collection, $extension, $name, $width, $height, $sharpen);
    }

    public static function getImageBase64FromUrl($url): ?string
    {
        if (!$url) {
            return null;
        }

        $urlParts = pathinfo($url);
        $extension = $urlParts['extension'] ?? 'jpg';
        $extension = explode('?', $extension)[0]; // Remoção do queryparam caso exista
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
//        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $response = curl_exec($ch);
        curl_close($ch);
        return 'data:image/' . $extension . ';base64,' . base64_encode($response);
    }

    /**
     * @param $data64
     * @param HasMedia|HasMediaTrait $object
     * @param string $collection
     * @param null $extension
     * @param null $name
     * @param null $width
     * @param null $height
     * @param null $sharpen
     * @return bool|Media
     * @throws DiskDoesNotExist
     * @throws FileCannotBeAdded
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public static function storeMediable(
        $data64,
        HasMedia $object,
        $collection = 'default',
        $extension = null,
        $name = null,
        $width = null,
        $height = null,
        $sharpen = null
    ) {
        if (!$data64) {
            return false;
        }
        if (is_array($data64) && count($data64) >= 2) {
            throw new ResourceException('Não é possível enviar dois uploads nesse método');
        }
        if (is_array($data64)) {
            $data64 = $data64[0];
        }
        if (!$extension) {
            $extension = self::extractExtension($data64);
        }

        $imageName = date('Ymdhis') . '-' . Str::orderedUuid() . $extension;
        $media = $object
            ->addMediaFromBase64($data64)
            ->usingFileName($imageName)
            ->setName($name ?: $imageName);

        if ($width) {
            $media->width($width);
        }
        if ($height) {
            $media->height($height);
        }
        if ($sharpen) {
            $media->sharpen($sharpen);
        }

        $media = $media->toMediaCollection($collection);

        if ($name) {
            $media->name = $name;
            $media->file_name = $name . '.' . $media->getExtensionAttribute();
            $media->save();
        }

        return $media;
    }

    /**
     * @param $data64
     * @return bool|string
     */
    public static function extractExtension($data64)
    {
        if (strpos($data64, ';base64')) {
            $extension = explode('/', $data64);
            $extension = explode(';', $extension[1]);
            return '.' . $extension[0];
        }
        Sentry::capture('Não foi possível extrair a extensão do arquivo.', ['data' => $data64]);
        return null;
    }

}
