<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Events\ModelBase\ModelUpdated;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Interfaces\CommentableInterface;
use Rockapps\RkLaravel\Interfaces\FavoritableInterface;
use Rockapps\RkLaravel\Traits\Commentable;
use Rockapps\RkLaravel\Traits\Favoritable;
use Rockapps\RkLaravel\Traits\HasAssignees;
use Rockapps\RkLaravel\Traits\HasCategories;
use Rockapps\RkLaravel\Traits\HasObjectConfigOptions;
use Rockapps\RkLaravel\Traits\Like\Likeable;
use Rockapps\RkLaravel\Traits\Rate\Rateable;
use Rockapps\RkLaravel\Traits\Vote\Votable;
use Rockapps\RkLaravel\Transformers\PostTransformer;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;

/**
 * Rockapps\RkLaravel\Models\Post
 *
 * @property Collection|\Rockapps\RkLaravel\Models\Category[] $categories
 * @property-read int|null $categories_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Comment[] $comments
 * @property-read int|null $comments_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Rating[] $likes
 * @property-read int|null $likes_count
 * @property-read Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Rating[] $ratings
 * @property-read int|null $ratings_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Rating[] $votes
 * @property-read int|null $votes_count
 * @method static Builder|\Rockapps\RkLaravel\Models\Post filter($input = [], $filter = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post newModelQuery()
 * @method static Builder|\Rockapps\RkLaravel\Models\Post newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Post onlyTrashed()
 * @method static Builder|\Rockapps\RkLaravel\Models\Post paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post query()
 * @method static Builder|\Rockapps\RkLaravel\Models\Post simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereLike($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\Post withAllCategories($categories)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post withAnyCategories($categories)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post withCategories($categories)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Post withTrashed()
 * @method static Builder|\Rockapps\RkLaravel\Models\Post withoutAnyCategories()
 * @method static Builder|\Rockapps\RkLaravel\Models\Post withoutCategories($categories)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Post withoutTrashed()
 * @mixin Eloquent
 * @property int $id
 * @property string $title
 * @property string|null $heading
 * @property string $slug
 * @property string $status
 * @property string $owner_type
 * @property int $owner_id
 * @property string $visibility
 * @property Carbon $posted_at
 * @property Carbon $approved_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereApprovedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereCreatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereDeletedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereHeading($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereOwnerId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereOwnerType($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post wherePostedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereSlug($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereStatus($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereTitle($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereUpdatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereVisibility($value)
 * @property-read Model|Eloquent $owner
 * @property-read Collection|\Rockapps\RkLaravel\Models\PostBlock[] $blocks
 * @property-read int|null $blocks_count
 * @property string|null $type
 * @property string|null $content
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereContent($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Post whereType($value)
 * @property int|null $category_id
 * @property int|null $priority_id
 * @property Carbon|null $start_at
 * @property Carbon|null $end_at
 * @property-read Collection|\Rockapps\RkLaravel\Models\Assignee[] $assignees
 * @property-read int|null $assignees_count
 * @property-read \Rockapps\RkLaravel\Models\ConfigOption|null $categoryOption
 * @property-read \Rockapps\RkLaravel\Models\ConfigOption|null $priorityOption
 * @method static Builder|Post whereCategoryId($value)
 * @method static Builder|Post whereEndAt($value)
 * @method static Builder|Post wherePriorityId($value)
 * @method static Builder|Post whereStartAt($value)
 * @property-read Collection|\Rockapps\RkLaravel\Models\Favorite[] $favorites
 * @property-read int|null $favorites_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\ObjectOption[] $objectOptions
 * @property-read int|null $object_options_count
 * @method static Builder|Post withAllObjectConfigOptions($objectConfigOptions = [], $option_name = null)
 * @method static Builder|Post withAnyObjectConfigOptions($objectConfigOptions = [], $option_name = null)
 */
class Post extends ModelBase implements CommentableInterface, HasMedia, FavoritableInterface
{
    use SoftDeletes;
    use Rateable, Votable, Likeable;
    use Favoritable;
    use Commentable;
    use HasMediaTrait;
    use HasCategories;
    use HasAssignees;
    use HasObjectConfigOptions;

    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_PENNDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PENNDING,
        self::STATUS_APPROVED,
    ];
    public const STATUS_NAME = [
        self::STATUS_DRAFT => 'Rascunho',
        self::STATUS_PENNDING => 'Pendente',
        self::STATUS_APPROVED => 'Aprovado',
    ];

    public string $transformer = PostTransformer::class;

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'category_id' => 'int',
		'id' => 'int',
		'owner_id' => 'int',
		'priority_id' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'approved_at',
		'created_at',
		'deleted_at',
		'end_at',
		'posted_at',
		'start_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'approved_at',
		'category_id',
		'content',
		'end_at',
		'heading',
		'owner_id',
		'owner_type',
		'posted_at',
		'priority_id',
		'slug',
		'start_at',
		'status',
		'title',
		'type',
		'visibility',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'approved_at' => 'required|date',
		'category_id' => 'nullable|numeric',
		'content' => 'nullable',
		'end_at' => 'nullable|date',
		'heading' => 'nullable|max:191',
		'owner_id' => 'required|numeric',
		'owner_type' => 'required|max:191',
		'posted_at' => 'required|date',
		'priority_id' => 'nullable|numeric',
		'slug' => 'required|max:191',
		'start_at' => 'nullable|date',
		'status' => 'required|max:191',
		'title' => 'required|max:191',
		'type' => 'nullable|max:191',
		'visibility' => 'required|max:191',
		###### REPLACE-RULES-END ######
        'status' => 'required|string|in:DRAFT,PENDING,APPROVED',
    ];

    protected $guarded = [];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
        'visibility' => 'ALL'
    ];

//    public static function bootSaved(self $user) {
//        event(new ModelUpdated($user));
//    }

//    public static function boot()
//    {
//        static::saved(function ($user) {
//            dd(1);
//            event(new ModelUpdated($user));
//        });
//        parent::boot();
//    }

    public function validate(array $rules = array()): bool
    {
        if (!$this->slug) {
            $this->slug = Str::slug($this->title);
        }
        if (!$this->posted_at) {
            $this->posted_at = now();
        }
        if (!$this->approved_at) {
            $this->approved_at = now();
        }

        $cat = ConfigOption::whereType(Constants::CO_CAT_POSTS)->find($this->category_id);
        if (!$cat) throw new ResourceException("Categoria Inválida");

        return parent::validate($rules);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(PostBlock::class, 'post_id', 'id');
    }

    public function owner(): MorphTo
    {
        return $this->morphTo('owner');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(600)
//            ->height(232)
            ->sharpen(10);
    }

    public function categoryOption(): HasOne
    {
        return $this->hasOne(ConfigOption::class, 'id', 'category_id');
    }

    public function priorityOption(): HasOne
    {
        return $this->hasOne(ConfigOption::class, 'id', 'priority_id');
    }

    public function modelFilter(): ?string
    {
        $filter = config('rk-laravel.post.filter', \Rockapps\RkLaravel\ModelFilters\PostFilter::class);
        return $this->provideFilter($filter);
    }
}
