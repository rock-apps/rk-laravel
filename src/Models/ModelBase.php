<?php

namespace Rockapps\RkLaravel\Models;

use App;
use Auth;
use DB;
use Eloquent;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Events\ModelBase\ModelCreated;
use Rockapps\RkLaravel\Events\ModelBase\ModelDeleted;
use Rockapps\RkLaravel\Events\ModelBase\ModelUpdated;
use Rockapps\RkLaravel\Exceptions\AccessModelDeniedException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Exceptions\StoreResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Traits\ModelBaseSave;
use Sentry\Severity;
use Validator;

use function count;
use function property_exists;

/**
 * Rockapps\RkLaravel\Models\ModelBase
 *
 * @method static Builder|ModelBase newModelQuery()
 * @method static Builder|ModelBase newQuery()
 * @method static Builder|ModelBase query()
 * @mixin Eloquent
 * @method static Builder|ModelBase filter($input = [], $filter = null)
 * @method static Builder|ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|ModelBase whereLike($column, $value, $boolean = 'and')
 */
class ModelBase extends Model
{
    use Filterable;
    use ModelBaseSave;

    public static bool $SEND_UPDATED_EVENT = false;
    public static bool $SEND_DELETED_EVENT = false;
    public static bool $SEND_CREATED_EVENT = false;

    public const PERMISSION_READ = 'READ';
    public const PERMISSION_WRITE = 'WRITE';
    public string $human_name = 'ModelBase';
    protected $rules = [];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar.',
        'error.not_found' => 'Registro não encontrado.',
        'error.access_denied' => 'Você não possui permissão para acessar esse registro.',
    ];

    protected $guarded = [];

    public static function boot()
    {
        parent::boot();

        self::updating(function (self $model) {
            if (method_exists($model, 'bootUpdating')) {
                $model::bootUpdating($model);
            }
            if(property_exists($model,'updated_by')) {
                $model->updated_by = \Auth::id();
            }

        });
        self::updated(function (self $model) {
            if (method_exists($model, 'bootUpdated')) {
                $model::bootUpdated($model);
            }
            if($model::$SEND_UPDATED_EVENT) {
                event(new ModelUpdated($model,"App.User.$model->id",'UserUpdated',UserTransformer::class));
            }
        });

        self::saving(function (self $model) {
            if (method_exists($model, 'bootSaving')) {
                $model::bootSaving($model);
            }
        });
        self::saved(function (self $model) {
            if (method_exists($model, 'bootSaved')) {
                $model::bootSaved($model);
            }
        });

        self::creating(function (self $model) {
            if (method_exists($model, 'bootCreating')) {
                $model::bootCreating($model);
            }
            if(property_exists($model,'created_by')) {
                $model->created_by = \Auth::id();
            }
        });
        self::created(function (self $model) {
            if (method_exists($model, 'bootCreated')) {
                $model::bootCreated($model);
            }

            if($model::$SEND_CREATED_EVENT) {
                event(new ModelCreated($model));
            }
        });

        self::deleting(function (self $model) {
            if (method_exists($model, 'bootDeleting')) {
                $model::bootDeleting($model);
            }
        });
        self::deleted(function (self $model) {
            if (method_exists($model, 'bootDeleted')) {
                $model::bootDeleted($model);
            }

            if($model::$SEND_DELETED_EVENT) {
                event(new ModelDeleted($model));
            }
            if(property_exists($model,'deleted_by')) {
                $model->deleted_by = \Auth::id();
            }
        });
    }

    public static function getHumanName(): string
    {
        $human = (new self)->human_name;
        if ($human === 'ModelBase') {
            $human = self::class;
        }
        return $human;
    }

    public static function getRulesRequest(): array
    {
        $self = new self();
        return property_exists($self, 'rules') ? $self->rules : [];
    }

    /**
     * @param array $attributes
     * @param array $states
     * @param bool $create
     * @param int $qty
     * @return self[]|self|$this|$this[]
     */
    public static function factory(array $attributes = [], int $qty = 1, array $states = [], bool $create = true)
    {
        $class = get_called_class();

        if ($create) {
            $results = factory($class, $qty)->states($states)->create($attributes);
        } else {
            $results = factory($class, $qty)->states($states)->make($attributes);
        }

        return count($results) === 1 ? $results[0] : $results;
    }

    /**
     * Este método é uma extensão do original, apenas invertendo a ordem do guarded e fo getFillable
     * Como as funções de CLI já preenchem todos os campos como fillable, priorizamos o guardaded
     *
     * Determine if the given attribute may be mass assigned.
     *
     * @param string $key
     * @return bool
     */
    public function isFillable($key)
    {
        if (static::$unguarded) {
            return true;
        }

        // If the attribute is explicitly listed in the "guarded" array then we can
        // return false immediately. This means this attribute is definitely not
        // fillable and there is no point in going any further in this method.
        if ($this->isGuarded($key)) {
            return false;
        }

        // If the key is in the "fillable" array, we can of course assume that it's
        // a fillable attribute. Otherwise, we will check the guarded array when
        // we need to determine if the attribute is black-listed on the model.
        if (in_array($key, $this->getFillable(), true)) {
            return true;
        }


        return empty($this->getFillable()) &&
            !Str::startsWith($key, '_');
    }

    public function canRead($user = null, $throw_exception = true): bool
    {
        if (!$user) {
            $user = Auth::getUser();
        }
        return $this->checkPermission($user, self::PERMISSION_READ, $throw_exception);
    }

    /**
     * Utilizar essa função no método autorize das requests
     * Estender essa função para o projeto atual
     *
     * @param User $user
     * @param string $action
     * @param bool $throw_exception
     * @return bool
     */
    public function checkPermission($user, $action = self::PERMISSION_WRITE, $throw_exception = true): bool
    {
        $has_access = Assignee::where('assignee_type', get_class($user))
            ->where('assignee_id', $user->id)
            ->where('object_type', get_class($this))
            ->where('object_id', $this->id)
            ->when($action === self::PERMISSION_WRITE, static function (Builder $q) {
                return $q->where('can_write', 1);
            })
            ->when($action === self::PERMISSION_READ, static function (Builder $q) {
                return $q->where('can_read', 1);
            })
            ->exists();

        if ($has_access) {
            return true;
        }

        $valMessages = $this->getValidationMessages();

        $message = "Você não possui permissão para acessar esse registro";
        if (array_key_exists('error.access_denied', $valMessages)) {
            $message = $valMessages['error.access_denied'];
        }
        if ($throw_exception) {
            throw new AccessModelDeniedException($message);
        }

        return false;
    }

    public function canWrite($user = null, $throw_exception = true): bool
    {
        if (!$user) {
            $user = Auth::getUser();
        }
        return $this->checkPermission($user, self::PERMISSION_WRITE, $throw_exception);
    }

    /**
     * Sincroniza o relacionamento HasMany
     * Utilizar principalmente no controller.
     *
     * $campaign->syncRelationHasMany($request->get('elements'), 'elements', true);
     *
     * @param $attributes
     * @param $relation
     * @param bool $delete
     * @param array $fillable
     * @return Relation
     */
    public function syncRelationHasMany($attributes, $relation, $delete = true, $fillable = []): Relation
    {
        $c = collect($attributes);

        if ($delete) {
            $this->$relation()->whereNotIn('id', $c->pluck('id')->filter()->toArray())->delete();
        }

        $model = $this->$relation()->getModel();
        $this->$relation()->saveMany(
            $c->map(function ($data) use ($model, $fillable) {
                $filtered_data = [];
                if (!$fillable) {
                    $fillable = $model->fillable;
                }
                foreach ($fillable as $key) {
                    if (array_key_exists($key, $data)) {
                        $filtered_data[$key] = $data[$key];
                    }
                }

                if (!array_key_exists('id', $data) || !$data['id']) {
                    // O novo objeto é instanciado, porém não persistido.
                    // Ele será persistido no método saveMany
                    return new $model($filtered_data);
                }

                // O objeto é obtido na base e atualizado
                $obj = $model::findOrFail($data['id']);
                $obj->fill($filtered_data);
                $obj->save();
                return $obj;
            })
        );
        return $this->$relation();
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
            if (DB::transactionLevel()) {
                DB::rollBack();
            }

            $msg = array_key_exists(
                'error.save',
                $this->validationMessages
            ) ? $this->validationMessages['error.save'] : 'Erro ao salvar objeto ' . get_class($this);

            if (config('rk-laravel.sentry.log_validation_messages')) {
                Sentry::capture($msg, $this->getErrors(), Severity::DEBUG());
            }
            if (App::environment('testing') || App::runningInConsole()) {
                dump($msg, $this->getErrors(), $options, $this->toArray());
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
    public function validate(array $rules = array()): bool
    {
        // check for overrides, then remove any empty rules
        $rules = (empty($rules)) ? $this->rules : $rules;

        foreach ($rules as $field => $rls) {
            if ($rls === '') {
                unset($rules[$field]);
            }
        }

        if (empty($rules)) {
            return true;
        }

        $validator = Validator::make($this->getAttributes(), $rules, $this->validationMessages);

        if ($validator->passes()) {
            return true;
        }

        // otherwise set the new ones
        $this->validationErrors = $validator->messages();
        return false;
    }

    /** @noinspection ForgottenDebugOutputInspection */

    public function fillOnUpdate(array $attributes = []): self
    {
        $update_fields = $this->fillable_on_update ?? $this->fillable;
        foreach ($attributes as $attribute => $v) {
            if (!in_array($attribute, $update_fields, true)) {
                unset($attributes[$attribute]);
            }
        }
        return $this->fill($attributes);
    }

    /**
     * @param $attributes
     * @param User $user
     * @return $this
     */
    public function fillWithRole($attributes, $user = null): self
    {
//        $this->fillable_by_role['user'] = ['a','b','c'];
//        $this->fillable_by_role['customer'] = ['b','e'];

        if (!$user) {
            $user = Auth::getUser();
        }
        if (!$user) {
            throw new ResourceException(
                'É necessário passar um usuário ou o autenticado para utilizar o método fillWithRole'
            );
        }
        if (!$this->fillable_by_role) {
            throw new ResourceException('O método fillWithRole precisa da propriedade fillable_by_role no objeto');
        }

        $roles = array_keys($this->fillable_by_role);
        $fillable = [];

        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                /** @noinspection SlowArrayOperationsInLoopInspection */
                $fillable = array_merge($fillable, $this->fillable_by_role[$role]);
            }
        }

        $final_attributes = [];
        foreach ($attributes as $attribute => $value) {
            if (in_array($attribute, $fillable, true)) {
                $final_attributes[$attribute] = $value;
            }
        }

        return $this->fill($final_attributes);
    }
}
