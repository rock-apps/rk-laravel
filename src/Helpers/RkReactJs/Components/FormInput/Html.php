<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Html extends FormInputBase implements ComponentInterface
{
    use InputPlaceholderTrait;

    public static function create($field, $label = null, $modules = []): self
    {
//        if (!$formats) $formats = [
//            'inline' => [
//                ['font']
//            ]
//        ];
        if (!$modules) $modules = [
            'toolbar' => [
                [['size' => ['small', false, 'large', 'huge']]],
//                [['font'=>['Arial', 'Courier', 'Garamond', 'Tahoma', 'Times New Roman', 'Verdana']]],
//                [['font']],
//                ['color'],
//                [['background']],
//                [['align']],
//                ['align'],
                ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
                ['link', 'image'],
                ['blockquote', 'code-block'],
//                ['header'=> 1 , 'header'=> 2 ],               // custom button values
                [['list' => ['ordered', 'bullet']]],
                [['script' => ['sub', 'super']]],      // superscript/subscript
                [['indent' => ['-1', '+1']]],          // outdent/indent
//                ['direction' => 'rtl'],                         // text direction
//                ['size' => ['small', false, 'large', 'huge']],  // custom dropdown
//                ['header' => [1, 2, 3, 4, 5, 6, false]],
//                ['color' => [], 'background' => []],          // dropdown with defaults from theme
//                ['font' => []],
//                ['align' => []],
                ['clean']
            ]
        ];

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('html')
            ->setLabel($label)
            ->setPropsToInput('modules', $modules)//            ->setPropsToInput('formats', $formats)
            ;
    }

}
