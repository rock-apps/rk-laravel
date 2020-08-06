<?php

namespace Rockapps\RkLaravel\Tests\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rockapps\RkLaravel\Traits\Like\Likeable;
use Rockapps\RkLaravel\Traits\Rate\Rateable;
use Rockapps\RkLaravel\Traits\Vote\Votable;
use Rockapps\RkLaravel\Interfaces\CommentableInterface;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\Commentable;
use Rockapps\RkLaravel\Traits\HasCategories;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

/**
 * Rockapps\RkLaravel\Tests\Models\Post
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Address[] $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Comment[] $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Rating[] $likes
 * @property-read int|null $likes_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Rating[] $ratings
 * @property-read int|null $ratings_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Rating[] $votes
 * @property-read int|null $votes_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Tests\Models\Post onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post query()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Tests\Models\Post withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Tests\Models\Post withoutTrashed()
 * @mixin \Eloquent
 * @property \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Category[] $categories
 * @property-read int|null $categories_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post withAllCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post withAnyCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post withCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post withoutAnyCategories()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post withoutCategories($categories)
 * @property int $id
 * @property string $title
 * @property string|null $heading
 * @property string $slug
 * @property string $status
 * @property string $owner_type
 * @property int $owner_id
 * @property string $visibility
 * @property \Illuminate\Support\Carbon $posted_at
 * @property string $approved_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereHeading($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereOwnerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post wherePostedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Post whereVisibility($value)
 */
class Post extends ModelBase implements CommentableInterface, HasMedia
{
    use SoftDeletes, Filterable;
    use Rateable, Votable, Likeable;
    use Commentable;
    use HasMediaTrait;
    use HasCategories;


    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    protected $dates = [
        'posted_at'
    ];

    protected $fillable = [
        'title',
        'body',
        'posted_at',
    ];

    protected $rules = [
        'title' => 'required|string',
        'body' => 'required|string',
        'posted_at' => 'required|date',
    ];

//    public function registerMediaConversions(Media $media = null)
//    {
//        $this->addMediaConversion('thumb')
//            ->width(600)
////            ->height(232)
//            ->sharpen(10);
//    }
}
