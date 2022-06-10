<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Rockapps\RkLaravel\Models\IntegrationSebrae;
use Rockapps\RkLaravel\Notifications\PushMessageSent;

/**
 * Rockapps\RkLaravel\Models\PushMessageSent
 *
 * @property int $id
 * @property Carbon|null $sent_at
 * @property int $push_notification_id
 * @property int $user_device_id
 * @property int $user_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \Rockapps\RkLaravel\Models\UserDevice $device
 * @property-read \Rockapps\RkLaravel\Models\PushNotification $pushNotification
 * @property-read \Rockapps\RkLaravel\Models\User $user
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage newModelQuery()
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\PushMessage onlyTrashed()
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage query()
 * @method static bool|null restore()
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereCreatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereDeletedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereLike($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage wherePushNotificationId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereSentAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereUpdatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereUserDeviceId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereUserId($value)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\PushMessage withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\PushMessage withoutTrashed()
 * @mixin Eloquent
 * @property string $status
 * @property string|null $data
 * @property string|null $return
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereData($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereReturn($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereStatus($value)
 * @property string|null $response
 * @method static Builder|\Rockapps\RkLaravel\Models\PushMessage whereResponse($value)
 */
class PushMessage extends ModelBase
{
    use SoftDeletes;

    public const STATUS_WAITING = 'WAITING';
    public const STATUS_ERROR = 'ERROR';
    public const STATUS_SUCCESS = 'SUCCESS';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'id' => 'int',
		'push_notification_id' => 'int',
		'user_device_id' => 'int',
		'user_id' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'deleted_at',
		'sent_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'data',
		'push_notification_id',
		'response',
		'sent_at',
		'status',
		'user_device_id',
		'user_id',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'data' => 'nullable',
		'push_notification_id' => 'required|numeric',
		'response' => 'nullable',
		'sent_at' => 'nullable|date',
		'status' => 'required',
		'user_device_id' => 'required|numeric',
		'user_id' => 'required|numeric',
		###### REPLACE-RULES-END ######
    ];

    protected $guarded = [];

    protected $attributes = [
        'status' => self::STATUS_WAITING
    ];


    public function send(): bool
    {
        if ($this->isSent()) return true;

        /** @var PushMessageSent $notification */
        $notification = config('rk-laravel.push_notification.notification_sent', PushMessageSent::class);
        if ($notification) $this->user->notify(new $notification($this));

        return true;
    }

    public function isSent(): bool
    {
        return (bool)$this->sent_at;
    }

    public function pushNotification()
    {
        return $this->hasOne(PushNotification::class, 'id', 'push_notification_id')->withTrashed();
    }

    public function user(): HasOne
    {
        return $this->hasOne(config('rk-laravel.user.model', User::class), 'id', 'user_id');
    }

    public function device()
    {
        return $this->hasOne(UserDevice::class, 'id', 'user_device_id')->withTrashed();
    }
}
