<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\FormInputBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;

trait HasComponentFields
{

    public static function getFieldInput(
        string $field,
        $form_label = null
    ): ?FormInputBase {
        $field_element = self::getFieldDescriptions($field);

        if (!$field_element) {
            return null;
        }

        return ($field_element['input_field'])($field, $form_label ?? $field_element['label']);
    }

    /**
     * @param string|null $field
     * @param bool $include_all Inclui todos os campos, inclusive os do fillable
     * @return array|null
     */
    public static function getFieldDescriptions(string $field = null, bool $include_all = true): ?array
    {
        $casts = (new self)->casts;

        $setfields = self::getFields()->pluck('field')->toArray();

        $data = self::getFields();

        if ($include_all) {
            $data = $data->merge(
                collect((new self)->fillable)
                    ->filter(function ($item) use ($setfields) {
                        return !in_array($item, $setfields, true);
                    })
                    ->map(fn($item) => ['field' => $item, 'label' => $item])
            );
        }


        $fields = $data->map(function ($item) use ($casts) {
            $dates = (new self())->dates;

            if (isset($casts[$item['field']])) {
                $item['cast'] = $casts[$item['field']];
            } elseif (in_array($item['field'], $dates, true)) {
                $item['cast'] = 'date';
            } else {
                $item['cast'] = 'string';
            }

            $cast = $item['cast'];

            $item['input_field'] = $item['input_field'] ?? function ($field, $label) use ($cast) {
                if ($cast === 'bool') {
                    return Switche::create($field, $label);
                } elseif ($cast === 'decimal:2') {
                    return Number::createNumber($field, 2, $label);
                } elseif ($cast === 'int') {
                    return Number::createNumber($field, 0, $label);
                } elseif ($cast === 'date') {
                    return Date::createDate($field, $label);
                }
                return Input::createString($field, $label);
            };

            return $item;
        });


        if (!$field) {
            return $fields->toArray();
        }

        $item = $fields->filter(function ($item) use ($field) {
            return $item['field'] === $field;
        });

        // Se não encontrar ou tiver mais de 1 (???)
        if ($item->count() !== 1) {
            return null;
        }

        return $item->first();
    }

    public static function getFields(): Collection
    {
        // É necessário extender essa função
        return collect([
            [
                'field' => 'id',
                'label' => 'Cód',
            ],
//            [
//                'field' => 'assignee_id',
//                'label' => 'Responsável',
//                'input_field' => function ($field, $label) {
//                    return Selects::usersEmployees($field, $label);
//                }
//            ],
        ]);
    }

    public static function getAllFields(
        $checked_field,
        $store_on_field,
        $prefix_fields = null,
        bool $include_all = false
    ): array {
        $items = [];
        foreach (self::getFieldDescriptions(null, $include_all) as $item) {
            /** @var callable $input * */
            $input = $item['input_field'];
            $items[] = $input($prefix_fields . $item['field'], $item['label'] ?? 'Campo Sem Label')
                ->setShowIf($checked_field, [$item['field']])
                ->setStoreOnField($store_on_field);
        }

        return $items;
    }
}
