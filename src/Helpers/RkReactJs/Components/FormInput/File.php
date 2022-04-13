<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class File extends FormInputBase implements ComponentInterface
{

    public static function createFile($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('file')
            ->setLabel($label)
            ->setMaxCount(1)
            ->setPropsToFormItem('maxCount', 1)
            ->setCols(24, 24, 24, 24, 1);
    }

    public static function createFileMultiple($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('file')
            ->setLabel($label)
            ->setCols(24, 24, 24, 24, 1);
    }

    public function setMaxCount(int $value): self
    {
        return $this->setKeyValue(self::rkMaxCount, $value);
    }

    public static function createFileConfigOption($field, $label = null, array $collections = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('file_config_option')
            ->setKeyValue(self::rkReactJsConfigOptions, $collections)
            ->setLabel($label);
    }


}
