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

        if ($name) {
            $name = $name . $extension;
        } else {
            $name = date('Ymdhis') . '-' . Str::orderedUuid() . $extension;
        }

        $media = $object
            ->addMediaFromBase64($data64)
            ->usingFileName($name)
            ->setName($name);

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
            return '.' . self::mime2ext($extension[0]);
        }
        Sentry::capture('Não foi possível extrair a extensão do arquivo.', ['data' => $data64]);
        return null;
    }

    public static function mime2ext($mime)
    {
        $mime_map = [
            'application/bmp' => 'bmp',
            'application/cdr' => 'cdr',
            'application/coreldraw' => 'cdr',
            'application/excel' => 'xl',
            'application/excel' => 'xl',
            'application/excel' => 'xls',
            'application/gpg-keys' => 'gpg',
            'application/java-archive' => 'jar',
            'application/json' => 'json',
            'application/json' => 'json',
            'application/mac-binary' => 'bin',
            'application/mac-binhex' => 'hqx',
            'application/mac-binhex40' => 'hqx',
            'application/mac-binhex40' => 'hqx',
            'application/mac-compactpro' => 'cpt',
            'application/mac-compactpro' => 'cpt',
            'application/macbinary' => 'bin',
            'application/macbinary' => 'bin',
            'application/msexcel' => 'xls',
            'application/msexcel' => 'xls',
            'application/msword' => 'doc',
            'application/msword' => 'doc',
            'application/msword' => 'word',
            'application/octet-stream' => 'class',
            'application/octet-stream' => 'csv',
            'application/octet-stream' => 'dll',
            'application/octet-stream' => 'dms',
            'application/octet-stream' => 'exe',
            'application/octet-stream' => 'lha',
            'application/octet-stream' => 'lzh',
            'application/octet-stream' => 'pdf',
            'application/octet-stream' => 'sea',
            'application/octet-stream' => 'so',
            'application/octet-stream' => 'word',
            'application/oda' => 'oda',
            'application/oda' => 'oda',
            'application/ogg' => 'ogg',
            'application/pdf' => 'pdf',
            'application/pdf' => 'pdf',
            'application/pgp' => 'pgp',
            'application/php' => 'php',
            'application/pkcs-crl' => 'crl',
            'application/pkcs10' => 'p10',
            'application/pkcs7-mime' => 'p7c',
            'application/pkcs7-signature' => 'p7s',
            'application/pkix-cert' => 'crt',
            'application/pkix-crl' => 'crl',
            'application/postscript' => 'ai',
            'application/postscript' => 'eps',
            'application/postscript' => 'ps',
            'application/powerpoint' => 'ppt',
            'application/rar' => 'rar',
            'application/s-compressed' => 'zip',
            'application/smil' => 'smil',
            'application/videolan' => 'vlc',
            'application/vnd.google-earth.kml+xml' => 'kml',
            'application/vnd.google-earth.kmz' => 'kmz',
            'application/vnd.mif' => 'mif',
            'application/vnd.mpegurl' => 'm4u',
            'application/vnd.ms-excel' => 'xlsx',
            'application/vnd.ms-office' => 'ppt',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/vnd.msexcel' => 'csv',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/wbxml' => 'wbxml',
            'application/wmlc' => 'wmlc',
            'application/x-binary' => 'bin',
            'application/x-binhex40' => 'hqx',
            'application/x-bmp' => 'bmp',
            'application/x-cdr' => 'cdr',
            'application/x-compress' => 'z',
            'application/x-compressed' => '7zip',
            'application/x-coreldraw' => 'cdr',
            'application/x-director' => 'dcr',
            'application/x-director' => 'dcr',
            'application/x-director' => 'dir',
            'application/x-director' => 'dxr',
            'application/x-dos_ms_excel' => 'xls',
            'application/x-download' => 'pdf',
            'application/x-dvi' => 'dvi',
            'application/x-excel' => 'xls',
            'application/x-gtar' => 'gtar',
            'application/x-gzip' => 'gz',
            'application/x-gzip' => 'gzip',
            'application/x-gzip-compressed' => 'tgz',
            'application/x-httpd-php' => 'php',
            'application/x-httpd-php-source' => 'php',
            'application/x-jar' => 'jar',
            'application/x-java-application' => 'jar',
            'application/x-javascript' => 'js',
            'application/x-mac-binhex40' => 'hqx',
            'application/x-macbinary' => 'bin',
            'application/x-ms-excel' => 'xls',
            'application/x-msdownload' => 'exe',
            'application/x-msexcel' => 'xls',
            'application/x-pem-file' => 'pem',
            'application/x-photoshop' => 'psd',
            'application/x-php' => 'php',
            'application/x-pkcs10' => 'p10',
            'application/x-pkcs12' => 'p12',
            'application/x-pkcs7' => 'rsa',
            'application/x-pkcs7-certreqresp' => 'p7r',
            'application/x-pkcs7-mime' => 'p7c',
            'application/x-pkcs7-signature' => 'p7a',
            'application/x-rar' => 'rar',
            'application/x-rar-compressed' => 'rar',
            'application/x-shockwave-flash' => 'swf',
            'application/x-stuffit' => 'sit',
            'application/x-tar' => 'tar',
            'application/x-troff-msvideo' => 'avi',
            'application/x-win-bitmap' => 'bmp',
            'application/x-x509-ca-cert' => 'crt',
            'application/x-x509-user-cert' => 'pem',
            'application/x-xls' => 'xls',
            'application/x-zip' => 'zip',
            'application/x-zip-compressed' => 'zip',
            'application/xhtml+xml' => 'xhtml',
            'application/xls' => 'xls',
            'application/xml' => 'xml',
            'application/xspf+xml' => 'xspf',
            'application/zip' => 'zip',
            'audio/ac3' => 'ac3',
            'audio/aiff' => 'aif',
            'audio/midi' => 'midi',
            'audio/mp3' => 'mp3',
            'audio/mpeg' => 'mp3',
            'audio/mpeg3' => 'mp3',
            'audio/mpg' => 'mp3',
            'audio/ogg' => 'ogg',
            'audio/wav' => 'wav',
            'audio/wave' => 'wav',
            'audio/x-acc' => 'aac',
            'audio/x-aiff' => 'aif',
            'audio/x-au' => 'au',
            'audio/x-flac' => 'flac',
            'audio/x-m4a' => 'm4a',
            'audio/x-ms-wma' => 'wma',
            'audio/x-pn-realaudio' => 'ram',
            'audio/x-pn-realaudio-plugin' => 'rpm',
            'audio/x-realaudio' => 'ra',
            'audio/x-wav' => 'wav',
            'image/bmp' => 'bmp',
            'image/cdr' => 'cdr',
            'image/gif' => 'gif',
            'image/jp2' => 'jp2',
            'image/jpeg' => 'jpeg',
            'image/jpm' => 'jp2',
            'image/jpx' => 'jp2',
            'image/ms-bmp' => 'bmp',
            'image/pjpeg' => 'jpeg',
            'image/png' => 'png',
            'image/svg+xml' => 'svg',
            'image/tiff' => 'tiff',
            'image/vnd.adobe.photoshop' => 'psd',
            'image/vnd.microsoft.icon' => 'ico',
            'image/x-bitmap' => 'bmp',
            'image/x-bmp' => 'bmp',
            'image/x-cdr' => 'cdr',
            'image/x-ico' => 'ico',
            'image/x-icon' => 'ico',
            'image/x-ms-bmp' => 'bmp',
            'image/x-png' => 'png',
            'image/x-win-bitmap' => 'bmp',
            'image/x-windows-bmp' => 'bmp',
            'image/x-xbitmap' => 'bmp',
            'message/rfc822' => 'eml',
            'multipart/x-zip' => 'zip',
            'text/calendar' => 'ics',
            'text/comma-separated-values' => 'csv',
            'text/css' => 'css',
            'text/html' => 'htm',
            'text/html' => 'html',
            'text/html' => 'shtml',
            'text/json' => 'json',
            'text/php' => 'php',
            'text/plain' => 'log',
            'text/plain' => 'text',
            'text/plain' => 'txt',
            'text/richtext' => 'rtx',
            'text/rtf' => 'rtf',
            'text/srt' => 'srt',
            'text/vtt' => 'vtt',
            'text/x-comma-separated-values' => 'csv',
            'text/x-log' => 'log',
            'text/x-php' => 'php',
            'text/x-scriptzsh' => 'zsh',
            'text/x-vcard' => 'vcf',
            'text/xml' => 'xml',
            'text/xml' => 'xsl',
            'text/xsl' => 'xsl',
            'video/3gp' => '3gp',
            'video/3gpp' => '3gp',
            'video/3gpp2' => '3g2',
            'video/avi' => 'avi',
            'video/mj2' => 'jp2',
            'video/mp4' => 'mp4',
            'video/mpeg' => 'mpe',
            'video/mpeg' => 'mpeg',
            'video/mpeg' => 'mpg',
            'video/msvideo' => 'avi',
            'video/ogg' => 'ogg',
            'video/quicktime' => 'mov',
            'video/quicktime' => 'qt',
            'video/vnd.rn-realvideo' => 'rv',
            'video/webm' => 'webm',
            'video/x-f4v' => 'f4v',
            'video/x-flv' => 'flv',
            'video/x-ms-asf' => 'wmv',
            'video/x-ms-wmv' => 'wmv',
            'video/x-msvideo' => 'avi',
            'video/x-sgi-movie' => 'movie',
            'vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
            'vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'zz-application/zz-winassoc-cdr' => 'cdr',
        ];


        return $mime_map[$mime] ?? $mime;
    }

}
