<?php

namespace Rockapps\RkLaravel\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\ModelFilters\CategoryFilter;
use Rockapps\RkLaravel\Transformers\CategoryTransformer;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;

/**
 * Rockapps\RkLaravel\Models\Category
 *
 * @property int $id
 * @property string $name
 * @property string|null $slug
 * @property string|null $description
 * @property string|null $headline
 * @property string $color_front
 * @property string $color_back
 * @property string|null $icon
 * @property int $active
 * @property int $index
 * @property string $model
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $related
 * @property-write mixed $zipcode
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Category onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category query()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereColorBack($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereColorFront($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereHeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereModel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Category withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Category withoutTrashed()
 * @mixin \Eloquent
 * @property int|null $sequence
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereSequence($value)
 * @property string $model_type
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Category whereModelType($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 */
class Category extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, HasMedia
{
    use SoftDeletes;
    use Auditable;
    use HasMediaTrait;

    public $transformer = CategoryTransformer::class;

    protected $guarded = [];
    protected $casts = [
        'active' => 'bool',
        'index' => 'integer',
    ];
    protected $fillable = [
        'name',
        'slug',
        'description',
        'headline',
        'color_front',
        'color_back',
        'icon',
        'active',
        'index',
        'model_type'
    ];

    protected $attributes = [
        'active' => true,
        'color_front' => '#000000',
        'color_back' => '#ffffff',
    ];

    protected $rules = [
        'name' => 'required|string',
//        'slug' => 'required|string|unique:categories',
        'description' => 'nullable|string',
        'headline' => 'nullable|string',
        'color_front' => 'nullable|string',
        'color_back' => 'nullable|string',
        'icon' => 'nullable|string',
        'active' => 'required|boolean',
        'index' => 'nullable|numeric',
        'model_type' => 'required|string',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a categoria.',
        'error.not_found' => 'Categoria não encontrada.',
    ];

    public function validate(array $rules = array())
    {
        if (!$this->slug) $this->slug = Str::slug($this->name);

        $rules['slug'] = ['required', 'string', Rule::unique('categories')
            ->where('model_type', $this->model_type)
            ->where('slug', $this->slug)
        ];

        return parent::validate($rules); // TODO: Change the autogenerated stub
    }

    public function modelFilter()
    {
        return $this->provideFilter(CategoryFilter::class);
    }

    /**
     * @param Media|null $media
     * @throws \Spatie\Image\Exceptions\InvalidManipulation
     */
    public function registerMediaConversions(Media $media = null)
    {
        $this->addMediaConversion('thumb')
            ->keepOriginalImageFormat()
            ->width(600)
//            ->height(232)
            ->sharpen(10);
    }
}
