<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Rockapps\RkLaravel\Exceptions\StoreResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Traits\ModelBaseSave;
use Sentry\Severity;
use Watson\Validating\ValidatingTrait;

/**
 * Rockapps\RkLaravel\Models\ModelBase
 *
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase query()
 * @mixin \Eloquent
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereLike($column, $value, $boolean = 'and')
 */
class ModelBase extends \Illuminate\Database\Eloquent\Model
{
    use Filterable;
    use ModelBaseSave;

    protected $rules = [];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar.',
        'error.not_found' => 'Registro não encontrado.',
    ];

    public static function getRulesRequest()
    {
        $self = new self();
        return \property_exists($self, 'rules') ? $self->rules : [];
    }

    public function save(array $options = [])
    {
        $validated = $this->validate();
        $errors = $this->getErrors();
        $parent_save = false;
        if ($validated) {
            $parent_save = parent::save($options);
        }

        if (!$validated || $errors->isNotEmpty() || $this->isInvalid() || !$parent_save) {
            if (\DB::transactionLevel()) {
                \DB::rollBack();
            }

            $msg = array_key_exists('error.save',$this->validationMessages) ? $this->validationMessages['error.save'] : 'Erro ao salvar objeto '.get_class($this);

            if (config('rk-laravel.sentry.log_validation_messages')) {
                Sentry::capture($msg, $this->getErrors(), Severity::DEBUG());
            }
            if (\App::environment('testing')) {
                \var_dump($msg, $this->getErrors(), $options, $this->toArray());
            }
            if (\App::runningInConsole()) {
                \var_dump($msg, $this->getErrors(), $options, $this->toArray());
            }
            throw new StoreResourceException($msg, $this->getErrors());
        }
        return true;
    }

    /**
     * Validate the model instance
     *
     * @param array $rules Validation rules
     * @return bool
     */
    public function validate(array $rules = array())
    {
        // check for overrides, then remove any empty rules
        $rules = (empty($rules)) ? $this->rules : $rules;

        foreach ($rules as $field => $rls) {
            if ($rls == '') {
                unset($rules[$field]);
            }
        }

        if (empty($rules)) {
            return true;
        } else {

            // perform validation
            $validator = \Validator::make($this->getAttributes(), $rules, $this->validationMessages);

            if ($validator->passes()) {
                // if the model is valid, unset old errors
//                if ($this->validationErrors === null || $this->validationErrors->count() > 0) {
//                    $this->validationErrors = new MessageBag;
//                }
                return true;
            } else {
                // otherwise set the new ones
                $this->validationErrors = $validator->messages();
                return false;
            }
        }

    }

    public function transform($transformer = null, $keep_data_index = false, $extra_data = [])
    {
        if (!$transformer) {
            if ($this->transformer) {
                $transformer = $this->transformer;
            } else {
                $elements = explode('\\', get_class($this));
                $transformer = '\\App\\Transformers\\' . $elements[2] . 'Transformer';
            }
        }


        if (!$transformer) {
            $transformer = $this->transformer;
        }

        $transformation = fractal($this, new $transformer($extra_data));
        $data = $transformation->toArray();
        if ($keep_data_index) {
            return $data;
        } else {
            return $data['data'];
        }
    }
}
