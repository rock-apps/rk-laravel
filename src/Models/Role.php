<?php namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Traits\ModelBaseSave;
use Rockapps\RkLaravel\Transformers\RoleTransformer;
use Symfony\Component\Console\Exception\LogicException;
use Zizaco\Entrust\EntrustRole;

/**
 * Rockapps\RkLaravel\Models\Role
 *
 * @property int $id
 * @property string $name
 * @property string|null $display_name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|Permission[] $perms
 * @property-read int|null $perms_count
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereDisplayName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Role extends EntrustRole
{
//    use ModelBaseSave;

    public $transformer = RoleTransformer::class;
    protected $table = 'roles';
    protected $rules = [
        'name' => 'required',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a função.',
        'error.not_found' => 'Função não encontrada.',
    ];


    /**
     * @param $name
     * @return User[]|\Illuminate\Database\Eloquent\Collection|mixed
     */
    public static function getUsersWithRoleName($name)
    {
        return self::whereName($name)->first()->users;
    }

    public static function permissioners($names = [])
    {
        $data = [];

        foreach ($names as $name) {

            /** @var Role $role */
            $role = Role::query()
                ->where('name', '=', $name)
                ->get()->first();

            if (!$role) {
                throw new LogicException('Permissão não encontrada: ' . $name);
            }

            foreach ($role->users as $user) {
                $item = [
                    'role_id' => $role->id,
                    'role_name' => $role->name,
                    'role_description' => $role->description,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                ];
                $data[] = $item;
            }
        }
        $data_group = collect($data);
        $data = $data_group->groupBy('user_id');

        return $data->toArray();
    }

    /**
     * @param $name
     * @return Role
     */
    public static function findOrFailByName($name)
    {
        $role = Role::whereName($name)->first();
        if (!$role) {
            throw (new \Illuminate\Database\Eloquent\ModelNotFoundException)->setModel(
                get_class(new Role()), $name
            );
        }
        return $role;
    }


    public static function boot()
    {
        parent::boot();
        self::creating(function (Role $role) {
            $role_exist = Role::where('user_id', $role->user_id)
                ->where('role_id', $role->role_id)
                ->count();
            if ($role_exist) {
                throw new ResourceException('Este usuário já possui este perfil de acesso');
            }
        });
    }

    /**
     * Get the custom validation messages being used by the model.
     *
     * Não conseguimos utilizar o ValidatingTrait aqui
     *
     * @return array
     */
    public function getValidationMessages()
    {
        return isset($this->validationMessages) ? $this->validationMessages : [];
    }
}
