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
            ->setPropsToFormItem('maxCount', 1);
    }

    public static function createFileSingleUrl($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        /** @noinspection PhpPossiblePolymorphicInvocationInspection */
        return (new self($field))->setType('file')
            ->setPropsToInput('listType','picture-card')
            ->setLabel($label)
            ->setMaxCount(1)
            ;
    }

    public static function createFileMultiple($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('file')
            ->setLabel($label);
    }

    public function setMaxCount(int $value): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('maxCount',$value);
    }

    public static function createFileConfigOption($field, $label = null, array $collections = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('file_config_option')
            ->setKeyValue(self::rkReactJsConfigOptions, $collections)
            ->setLabel($label);
    }


}
