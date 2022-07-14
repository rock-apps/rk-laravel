<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\ModelFilters\BannerFilter;
use Rockapps\RkLaravel\Transformers\BannerTransformer;
use Spatie\Image\Exceptions\InvalidManipulation;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;


/**
 * Rockapps\RkLaravel\Models\Banner
 *
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read Model|Eloquent $object
 * @method static Builder|Banner filter($input = [], $filter = null)
 * @method static Builder|Banner newModelQuery()
 * @method static Builder|Banner newQuery()
 * @method static \Illuminate\Database\Query\Builder|Banner onlyTrashed()
 * @method static Builder|Banner paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|Banner query()
 * @method static Builder|Banner simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|Banner whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|Banner whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|Banner whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|Banner withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Banner withoutTrashed()
 * @mixin Eloquent
 * @property int $id
 * @property string|null $title
 * @property bool $active
 * @property string|null $link_url
 * @property string|null $image
 * @property string|null $object_type
 * @property int|null $object_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|Banner whereActive($value)
 * @method static Builder|Banner whereCreatedAt($value)
 * @method static Builder|Banner whereDeletedAt($value)
 * @method static Builder|Banner whereId($value)
 * @method static Builder|Banner whereImage($value)
 * @method static Builder|Banner whereLinkUrl($value)
 * @method static Builder|Banner whereObjectId($value)
 * @method static Builder|Banner whereObjectType($value)
 * @method static Builder|Banner whereTitle($value)
 * @method static Builder|Banner whereUpdatedAt($value)
 * @property string|null $position
 * @method static Builder|Banner wherePosition($value)
 */
class Banner extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, HasMedia
{
    use SoftDeletes, Auditable;
    use HasMediaTrait;

    public string $transformer = BannerTransformer::class;

    protected $table = 'banners';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
        'active' => 'bool',
        'id' => 'int',
        'object_id' => 'int',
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
        'active',
        'image',
        'link_url',
        'object_id',
        'object_type',
        'position',
        'title',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
        'active' => 'required|bool',
        'image' => 'nullable',
        'link_url' => 'nullable|url',
        'object_id' => 'nullable|numeric',
        'object_type' => 'nullable',
        'position' => 'nullable',
        'title' => 'nullable',
        ###### REPLACE-RULES-END ######
    ];

    protected $guarded = [];

    protected $attributes = [
        'active' => true,
    ];

    public static function boot()
    {
        parent::boot();
    }

    public function validate(array $rules = array()): bool
    {
        return parent::validate($rules);
    }

    public function object()
    {
        return $this->morphTo('object');
    }

    /**
     * @param Media|null $media
     * @throws InvalidManipulation
     */
    public function registerMediaConversions(Media $media = null)
    {
        $this->addMediaConversion('thumb')
            ->keepOriginalImageFormat()
            ->width(640)
//            ->height(232)
            ->sharpen(10);

        $this->addMediaConversion('cover')
            ->keepOriginalImageFormat()
            ->width(1280)
            ->sharpen(10);
    }

    public function modelFilter()
    {
        return $this->provideFilter(config('rk-laravel.banner.filter', BannerFilter::class));
    }

}
