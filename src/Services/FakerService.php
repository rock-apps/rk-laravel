<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class FakerService
{
    const IMAGE_TYPE_ANIMALS = 'animals';
    const IMAGE_TYPE_CATS = 'cats';
    const IMAGE_TYPE_FASHION_CLOTHES = 'fashion-clothes';
    const IMAGE_TYPE_FOODS = 'foods';
    const IMAGE_TYPE_LANDSCAPE = 'landscape';
    const IMAGE_TYPE_PEOPLE = 'people';
    const IMAGE_TYPE_SPORTS = 'sports';
    const IMAGE_TYPE_TECHS = 'techs';
    const IMAGE_TYPE_TRANSPORTS = 'transports';
    const IMAGE_TYPES = [
        self::IMAGE_TYPE_ANIMALS,
        self::IMAGE_TYPE_CATS,
        self::IMAGE_TYPE_FASHION_CLOTHES,
        self::IMAGE_TYPE_FOODS,
        self::IMAGE_TYPE_LANDSCAPE,
        self::IMAGE_TYPE_PEOPLE,
        self::IMAGE_TYPE_SPORTS,
        self::IMAGE_TYPE_TECHS,
        self::IMAGE_TYPE_TRANSPORTS,
    ];

    public static function getImageBase64($type = null, $id = null)
    {
        if (!$type) {
            $type = self::IMAGE_TYPES[array_rand(self::IMAGE_TYPES)];
        }

        if (!in_array($type, self::IMAGE_TYPES)) {
            throw new ResourceException('Tipo de imagem inválido no Faker. Opções: ' . implode(',', self::IMAGE_TYPES));
        }

        $self = __DIR__;

        $path = $self . '/../Data/Faker/*/*.txt';

        if ($type) {
            $path = $self . "/../Data/Faker/$type/*.txt";
            if ($id) {
                $path = $self . "/../Data/Faker/$type/$id.txt";
            }
        }

        $image_url = collect(glob($path))->random(1)->first();

        return file_get_contents($image_url);
    }

    public static function convertJpgToTxt()
    {
        // Função utilizada inicialmente. Precisa ser adapatada para reutilização
//        foreach (Storage::disk('local')->directories('temp') as $folder) {
//            foreach (Storage::disk('local')->files($folder) as $key => $file) {
//                $file_path = storage_path('app/') . $file;
//                if (\Illuminate\Support\Str::contains($file, ['txt'])) {
//                    unlink($file_path);
//                }
//            }
//            foreach (Storage::disk('local')->files($folder) as $key => $file) {
//                $file_path = storage_path('app/') . $file;
//                if (\Illuminate\Support\Str::contains($file, ['png', 'jpg', 'jpeg'])) {
////                    dump($file_path);
//                    $new_name = storage_path('app/') . $folder . '/' . $key . '.jpg';
//                    rename($file_path, $new_name);
//                    $data = \Illuminate\Support\Str::limit(base64_encode(file_get_contents($new_name)), 40);
//                    $new_vile = storage_path('app/') . $folder . '/' . $key . '.txt';
//                    file_put_contents($new_vile, 'data:/jpeg;base64,' . $data);
//                }
//            }
//        }
    }


    public static function getUserName()
    {
        $faker = \Faker\Factory::create();
        return trim(str_replace(['Sr.', 'Sra.', 'Dr.', 'Dra', 'Srta.'], '', $faker->name));
    }

    public static function randomString($length = 10, $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ')
    {
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
