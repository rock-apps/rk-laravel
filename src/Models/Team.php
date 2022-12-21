<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\ModelFilters\TeamFilter;
use Rockapps\RkLaravel\Transformers\TeamTransformer;


/**
 * Rockapps\RkLaravel\Models\Team
 *
 * @property int $id
 * @property string $slug
 * @property string $type
 * @property string $name
 * @property string|null $short_name
 * @property string|null $object_type
 * @property string|null $description
 * @property bool $active
 * @property bool $system
 * @property bool $readonly
 * @property string|null $color
 * @property string|null $back_color
 * @property string|null $icon
 * @property string|null $icon_family
 * @property int|null $parent_id
 * @property int|null $image
 * @property int|null $sequence
 * @property array|null $meta
 * @property int|null $company_id
 * @property int|null $tenant_id
 * @property int|null $user_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Model|Eloquent $object
 * @property-read Collection|\Rockapps\RkLaravel\Models\User[] $users
 * @property-read int|null $users_count
 * @method static Builder|Team filter($input = [], $filter = null)
 * @method static Builder|Team newModelQuery()
 * @method static Builder|Team newQuery()
 * @method static \Illuminate\Database\Query\Builder|Team onlyTrashed()
 * @method static Builder|Team paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|Team query()
 * @method static Builder|Team simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|Team whereActive($value)
 * @method static Builder|Team whereBackColor($value)
 * @method static Builder|Team whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|Team whereColor($value)
 * @method static Builder|Team whereCompanyId($value)
 * @method static Builder|Team whereCreatedAt($value)
 * @method static Builder|Team whereDeletedAt($value)
 * @method static Builder|Team whereDescription($value)
 * @method static Builder|Team whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|Team whereIcon($value)
 * @method static Builder|Team whereIconFamily($value)
 * @method static Builder|Team whereId($value)
 * @method static Builder|Team whereImage($value)
 * @method static Builder|Team whereLike($column, $value, $boolean = 'and')
 * @method static Builder|Team whereMeta($value)
 * @method static Builder|Team whereName($value)
 * @method static Builder|Team whereObjectType($value)
 * @method static Builder|Team whereParentId($value)
 * @method static Builder|Team whereReadonly($value)
 * @method static Builder|Team whereSequence($value)
 * @method static Builder|Team whereShortName($value)
 * @method static Builder|Team whereSlug($value)
 * @method static Builder|Team whereSystem($value)
 * @method static Builder|Team whereTenantId($value)
 * @method static Builder|Team whereType($value)
 * @method static Builder|Team whereUpdatedAt($value)
 * @method static Builder|Team whereUserId($value)
 * @method static \Illuminate\Database\Query\Builder|Team withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Team withoutTrashed()
 * @mixin Eloquent
 * @property string $key
 * @method static Builder|Team whereKey($value)
 * @property-read Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\ConfigOption[] $children
 * @property-read int|null $children_count
 */
class Team extends ConfigOption
{
    public string $transformer = TeamTransformer::class;
    public string $human_name = 'Time';
    protected $table = 'config_options';
    protected $attributes = [
        'type' => Constants::CO_TIMES,
        'active' => true,
        'system' => false,
        'readonly' => false,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Time.',
        'error.not_found' => 'Time não encontrado.',
    ];

    public function users(): BelongsToMany
    {
        $class = config('rk-laravel.user.model', User::class);
        return $this->belongsToMany($class, 'team_user', 'team_id', 'user_id');
    }

    public function checkHasMember($user_id): bool
    {
        return (bool)$this->users()->get()->filter(function ($user) use ($user_id) {
            /** @var User $user */
            return $user->id === $user_id;
        })->count();
    }

    public function modelFilter(): string
    {
        return $this->provideFilter(TeamFilter::class);
    }
}
