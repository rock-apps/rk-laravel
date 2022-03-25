<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class File extends FormInputBase implements ComponentInterface
{

    public static function createFile($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('file')
            ->setLabel($label);
    }

    public static function createFileConfigOption($field, $label = null, array $collections = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('file_config_option')
            ->setKeyValue(self::rkReactJsConfigOptions, $collections)
            ->setLabel($label);
    }



}
