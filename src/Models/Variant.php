<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\ModelFilters\VariantFilter;
use Rockapps\RkLaravel\Traits\HasCategories;
use Rockapps\RkLaravel\Transformers\VariantTransformer;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;


/**
 * Rockapps\RkLaravel\Models\Variant
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $value
 * @property string $value_cast
 * @property string|null $description
 * @property string|null $icon
 * @property string|null $icon_family
 * @property string|null $color
 * @property int|null $sequence
 * @property string|null $image
 * @property string|null $url
 * @property string|null $style
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Model|Eloquent $object
 * @method static \Illuminate\Database\Eloquent\Builder|Variant filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Variant newQuery()
 * @method static Builder|Variant onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Variant paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant query()
 * @method static \Illuminate\Database\Eloquent\Builder|Variant simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereIconFamily($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereSequence($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereStyle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant whereValueCast($value)
 * @method static Builder|Variant withTrashed()
 * @method static Builder|Variant withoutTrashed()
 * @mixin Eloquent
 * @property-read Collection|\Rockapps\RkLaravel\Models\Category[] $categorias
 * @property-read int|null $categorias_count
 * @property-read Collection|Media[] $media
 * @property-read int|null $media_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Category[] $categories
 * @property-read int|null $categories_count
 * @method static \Illuminate\Database\Eloquent\Builder|Variant withAllCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant withAnyCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant withCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|Variant withoutAnyCategories()
 * @method static \Illuminate\Database\Eloquent\Builder|Variant withoutCategories($categories)
 */
class Variant extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, HasMedia
{
    use SoftDeletes, Auditable;
    use HasCategories;
    use HasMediaTrait;

    public string $transformer = VariantTransformer::class;

    protected $table = 'variants';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'id' => 'int',
		'sequence' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'deleted_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'color',
		'description',
		'icon',
		'icon_family',
		'image',
		'name',
		'sequence',
		'style',
		'type',
		'url',
		'value',
		'value_cast',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'color' => 'nullable|max:191',
		'description' => 'nullable|max:191',
		'icon' => 'nullable|max:191',
		'icon_family' => 'nullable|max:191',
		'image' => 'nullable|max:191',
		'name' => 'required|max:191',
		'sequence' => 'nullable|numeric',
		'style' => 'nullable|max:191',
		'type' => 'required|max:191',
		'url' => 'nullable',
		'value' => 'required|max:191',
		'value_cast' => 'required|max:191',
		###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
        'value_cast' => Parameter::TYPE_STRING
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a característica.',
        'error.not_found' => 'Característica não encontrada.',
    ];

    public function validate(array $rules = array()): bool
    {
        $rules['value_cast'] = ['required', Rule::in(Parameter::TYPES)];

        return parent::validate($rules);
    }

    public function getCastedValue()
    {
        switch ($this->value_cast) {
            case Parameter::TYPE_FLOAT:
            case Parameter::TYPE_CURRENCY:
                return (float)$this->value;
            case Parameter::TYPE_INT:
                return (int)$this->value;
            case Parameter::TYPE_BOOL:
                return (bool)$this->value;
            case Parameter::TYPE_STRING:
            default:
                return (string)$this->value;
        }
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(VariantFilter::class);
    }
}
