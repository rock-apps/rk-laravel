<?php

namespace Rockapps\RkLaravel\Services;

use Faker\Factory;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class FakerService
{
    public const IMAGE_TYPE_ANIMALS = 'animals';
    public const IMAGE_TYPE_CATS = 'cats';
    public const IMAGE_TYPE_FASHION_CLOTHES = 'fashion-clothes';
    public const IMAGE_TYPE_FOODS = 'foods';
    public const IMAGE_TYPE_LANDSCAPE = 'landscape';
    public const IMAGE_TYPE_PEOPLE = 'people';
    public const IMAGE_TYPE_SPORTS = 'sports';
    public const IMAGE_TYPE_TECHS = 'techs';
    public const IMAGE_TYPE_TRANSPORTS = 'transports';
    public const IMAGE_TYPES = [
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

        if (!in_array($type, self::IMAGE_TYPES, true)) {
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

    public static function imageUrlByPicsum(
        int $width,
        int $height,
        ?int $image_id = null,
        ?bool $grey = null,
        ?int $blur = null
    ): string {
        $url = 'https://picsum.photos/';

        if ($image_id) {
            $url .= 'id/' . $image_id . '/';
        }

        $url .= $width . '/';
        $url .= $height . '.jpg';

        if ($grey || $blur) {
            $url .= '?';
            $grey_param = null;
            if ($grey) {
                $grey_param = 'grayscale';
            }
            $blur_param = null;
            if ($blur) {
                $blur_param = "blur=$blur";
            }
            $random_param = null;
            if (!$image_id) {
                $random_param = 'random=' . random_int(1, 99999);
            }
            $url .= implode('&', array_filter([$grey_param, $blur_param, $random_param]));
        }
        return $url;
    }

    /**
     * Get either a Gravatar URL or complete image tag for a specified email address.
     *
     * @param string $email The email address
     * @param string $s Size in pixels, defaults to 80px [ 1 - 2048 ]
     * @param string $d Default imageset to use [ 404 | mp | identicon | monsterid | wavatar ]
     * @param string $r Maximum rating (inclusive) [ g | pg | r | x ]
     * @return String containing either just a URL or a complete image tag
     * @source https://gravatar.com/site/implement/images/php/
     */
    public static function imageUrlAvatarByGravatar(
        $email,
        $s = 80,
        $d = 'mp',
        $r = 'g'
    ): string {
        $url = 'https://www.gravatar.com/avatar/';
        $url .= md5(strtolower(trim($email)));
        $url .= "?s=$s&d=$d&r=$r";
        return $url;
    }

    public static function imageUrlAvatarByJoeschmoe(?string $gender = null, ?string $name = null): string
    {
        $url = 'https://joeschmoe.io/api/v1';

        if (!$gender && !$name) {
            return "$url/random";
        }

        if ($gender && !$name) {
            $gender = Str::lower($gender);
            if ($gender === 'male') {
                $arr = [
                    'james',
                    'jack',
                    'jed',
                    'joe',
                    'jia',
                    'jordan',
                    'jon',
                    'jake',
                    'jacques',
                    'jai',
                    'jude',
                    'josh',
                    'jean',
                    'jerry'
                ];
            } else {
                $arr = [
                    'jaqueline',
                    'jeri',
                    'jazebelle',
                    'jenni',
                    'julie',
                    'jolee',
                    'josephine',
                    'jana',
                    'jabala',
                    'jane',
                    'jeane',
                    'jess',
                    'jocelyn',
                    'jodi',
                ];
            }

            shuffle($arr);

            return "$url/$gender/$arr[0]";
        }

        if (!$gender && $name) {
            $name = Str::lower($name);
            return "$url/$name";
        }

        return "$url/$gender/$name";
    }

    public static function convertJpgToTxt(): void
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


    public static function getUserName(): string
    {
        $faker = Factory::create();
        return trim(str_replace(['Sr.', 'Sra.', 'Dr.', 'Dra', 'Srta.'], '', $faker->name));
    }

    public static function randomString(
        $length = 10,
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'
    ): string {
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
