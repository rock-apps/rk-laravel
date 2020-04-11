<?php namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\Transformers\PermissionTransformer;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Zizaco\Entrust\EntrustPermission;

/**
 * Rockapps\RkLaravel\Models\Permission
 *
 * @property int $id
 * @property string $name
 * @property string|null $display_name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|Role[] $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|Permission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission query()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereDisplayName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Permission extends EntrustPermission
{

    public $transformer = PermissionTransformer::class;

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a permissão.',
        'error.not_found' => 'Permissão não encontrada.'
    ];

    public static function throwNotFound($msg = null)
    {
        if (!$msg) {
            $instance = new static;
            if (array_has($instance->validationMessages, 'error.not_found')) {
                $msg = $instance->validationMessages['error.not_found'];
            }
        }
        throw new NotFoundHttpException($msg);
    }

}
