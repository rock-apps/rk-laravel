<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\ModelFilters\ConfigOptionFilter;
use Rockapps\RkLaravel\Transformers\ConfigOptionTransformer;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;


/**
 * Rockapps\RkLaravel\Models\ConfigOption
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
 * @property string|null $meta
 * @property int|null $company_id
 * @property int|null $tenant_id
 * @property int|null $user_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Model|Eloquent $object
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption newQuery()
 * @method static Builder|ConfigOption onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption query()
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereBackColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereIconFamily($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereObjectType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereReadonly($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereSequence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereShortName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereTenantId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ConfigOption whereUserId($value)
 * @method static Builder|ConfigOption withTrashed()
 * @method static Builder|ConfigOption withoutTrashed()
 * @mixin Eloquent
 * @property-read Collection|Media[] $media
 * @property-read int|null $media_count
 * @property-read Collection|ConfigOption[] $children
 * @property-read int|null $children_count
 */
class ConfigOption extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, HasMedia
{
    use SoftDeletes, Auditable, HasMediaTrait;

    public string $transformer = ConfigOptionTransformer::class;

    protected $table = 'config_options';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
        'active' => 'bool',
        'company_id' => 'int',
        'id' => 'int',
        'image' => 'int',
        'parent_id' => 'int',
        'readonly' => 'bool',
        'sequence' => 'int',
        'system' => 'bool',
        'tenant_id' => 'int',
        'user_id' => 'int',
        ###### REPLACE-CASTS-END ######
        'meta' => 'array',
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
        'created_at',
        'deleted_at',
        'updated_at',
        ###### REPLACE-DATES-END ######
    ];

    protected $guarded = [];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
        'active',
        'back_color',
        'color',
        'company_id',
        'description',
        'icon',
        'icon_family',
        'image',
        'meta',
        'name',
        'object_type',
        'parent_id',
        'readonly',
        'sequence',
        'short_name',
        'slug',
        'system',
        'tenant_id',
        'type',
        'user_id',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
        'active' => 'required|bool',
        'back_color' => 'nullable',
        'color' => 'nullable',
        'company_id' => 'nullable|numeric',
        'description' => 'nullable',
        'icon' => 'nullable',
        'icon_family' => 'nullable',
        'image' => 'nullable|numeric',
        'meta' => 'nullable',
        'name' => 'required',
        'object_type' => 'nullable',
        'parent_id' => 'nullable|numeric',
        'readonly' => 'required|bool',
        'sequence' => 'nullable|numeric',
        'short_name' => 'nullable',
        'slug' => 'required',
        'system' => 'required|bool',
        'tenant_id' => 'nullable|numeric',
        'type' => 'required',
        'user_id' => 'nullable|numeric',
        ###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
        'active' => true,
        'system' => false,
        'readonly' => false,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Configuração.',
        'error.not_found' => 'Configuração não encontrada.',
    ];

    public static function getAllTransformedByType(string $type): array
    {
        return self::whereType($type)->get()->map(function (ConfigOption $c) {
            return $c->transform();
        })->toArray();
    }

    /**
     * @param $type
     * @param $path string 'meta->initial'
     * @param $value string|array [true]
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public static function getFirstByTypeJson($type, $path, $value)
    {
        return self::where('type', $type)->whereJsonContains($path, $value)->first();
    }

    public static function createFast(
        string $name,
        string $type,
        ?string $short_name = null,
        ?string $color = null,
        ?string $back_color = null,
        ?array $meta = []
    ): self {
        return ConfigOption::create(
            [
                'name' => $name,
                'type' => $type,
                'short_name' => $short_name ?: $name,
                'color' => $color,
                'back_color' => $back_color,
                'meta' => $meta,
            ]
        );
    }

    public static function validateByType(string $type, int $id, ?string $exception_msg = null)
    {
        $config = self::whereType($type)->where('id', $id)->first();

        if (!$config) {
            if (!$exception_msg) {
                $exception_msg = "Opção não encontrada. ($type:$id)";
            }
            throw new ResourceException($exception_msg);
        }

        return $config;
    }

    public static function validateByTypes(array $types, int $id, ?string $exception_msg = null)
    {
        $config = self::whereIn('type', $types)->where('id', $id)->first();
        $types_str = implode(',', $types);
        if (!$config) {
            if (!$exception_msg) {
                $exception_msg = "Opção não encontrada. ($types_str:$id)";
            }
            throw new ResourceException($exception_msg);
        }

        return $config;
    }

    public function object(): MorphTo
    {
        return $this->morphTo('object');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    public function modelFilter(): string
    {
        return $this->provideFilter(ConfigOptionFilter::class);
    }

    public function validate(array $rules = array()): bool
    {
        if (!$this->slug) {
            $this->slug = Str::slug($this->name);
        } else {
            $this->slug = Str::slug($this->slug);
        }

        $this->type = Str::slug($this->type);

        return parent::validate($rules);
    }
}
