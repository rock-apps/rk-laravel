<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use EloquentFilter\Filterable;
use Iben\Statable\Models\StateHistory;
use Iben\Statable\Statable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\ModelFilters\PushNotificationFilter;
use Rockapps\RkLaravel\Services\PushNotificationService;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Traits\States\PushNotificationStateTrait;
use Rockapps\RkLaravel\Transformers\PushNotificationTransformer;

/**
 * Rockapps\RkLaravel\Models\PushNotification
 *
 * @property int $id
 * @property string $name
 * @property string $status
 * @property string $type
 * @property string $channel
 * @property string $destination
 * @property Carbon $scheduled_at
 * @property string $title
 * @property string|null $body
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property string|null $object_type
 * @property int|null $object_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|\Rockapps\RkLaravel\Models\PushMessage[] $pushMessages
 * @property-read int|null $push_messages_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\PushNotification onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification query()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereChannel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereDestination($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereFinishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereObjectType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\PushNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\PushNotification withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\PushNotification withoutTrashed()
 * @mixin Eloquent
 * @property-read Collection|StateHistory[] $stateHistory
 * @property-read int|null $state_history_count
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @method static Builder|PushNotification isPast()
 * @property string|null $destination_model_type
 * @property int|null $destination_model_id
 * @property int|null $total_count
 * @property int|null $total_error
 * @property int|null $total_success
 * @property int|null $total_waiting
 * @property float|null $total_perc
 * @method static Builder|PushNotification whereDestinationModelId($value)
 * @method static Builder|PushNotification whereDestinationModelType($value)
 * @method static Builder|PushNotification whereTotalCount($value)
 * @method static Builder|PushNotification whereTotalError($value)
 * @method static Builder|PushNotification whereTotalPerc($value)
 * @method static Builder|PushNotification whereTotalSuccess($value)
 * @method static Builder|PushNotification whereTotalWaiting($value)
 * @property-read Model|\Eloquent $destinationModel
 */
class PushNotification extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Statable, Auditable;
    use PushNotificationStateTrait;

    public const STATUS_SENDING = 'SENDING';
    public const STATUS_SCHEDULED = 'SCHEDULED';
    public const STATUS_FINISHED = 'FINISHED';

    public const STATUS_NAME = [
        self::STATUS_SENDING => 'Enviando',
        self::STATUS_SCHEDULED => 'Agendado',
        self::STATUS_FINISHED => 'Finalizado',
    ];

    public const CHANNEL_PUSH = 'PUSH';

    public string $transformer = PushNotificationTransformer::class;

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'destination_model_id' => 'int',
		'id' => 'int',
		'object_id' => 'int',
		'total_count' => 'int',
		'total_error' => 'int',
		'total_perc' => 'float',
		'total_success' => 'int',
		'total_waiting' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'deleted_at',
		'finished_at',
		'scheduled_at',
		'started_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'body',
		'channel',
		'destination',
		'destination_model_id',
		'destination_model_type',
		'finished_at',
		'name',
		'object_id',
		'object_type',
		'scheduled_at',
		'started_at',
		'status',
		'title',
		'total_count',
		'total_error',
		'total_perc',
		'total_success',
		'total_waiting',
		'type',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'body' => 'nullable',
		'channel' => 'required',
		'destination' => 'required',
		'destination_model_id' => 'nullable|numeric',
		'destination_model_type' => 'nullable',
		'finished_at' => 'nullable|date',
		'name' => 'required',
		'object_id' => 'nullable|numeric',
		'object_type' => 'nullable',
		'scheduled_at' => 'required|date',
		'started_at' => 'nullable|date',
		'status' => 'required',
		'title' => 'required',
		'total_count' => 'nullable|numeric',
		'total_error' => 'nullable|numeric',
		'total_perc' => 'nullable|numeric',
		'total_success' => 'nullable|numeric',
		'total_waiting' => 'nullable|numeric',
		'type' => 'required',
		###### REPLACE-RULES-END ######
        'name' => 'required|string',
        'channel' => 'required|string',
        'type' => 'required|string',
        'destination' => 'required|string',
        'scheduled_at' => 'required|date',
        'title' => 'required|string',
        'body' => 'nullable|string',
        'destination_model_id' => 'nullable|numeric',
        'destination_model_type' => 'nullable',
    ];

    protected $guarded = [];

    protected $attributes = [
        'channel' => self::CHANNEL_PUSH,
        'status' => self::STATUS_SCHEDULED,
    ];


    public function validate(array $rules = array()): bool
    {
        /** @var PushNotificationService $service */
        $service = config('rk-laravel.push_notification.service', PushNotificationService::class);

        $valid = $service::destinations()->filter(function ($destination) {
            return $this->destination === $destination['key'];
        });

        if (!$valid->count()) {
            throw new ResourceException('Destinatário de Push Notification inválido');
        }

        return parent::validate($rules);
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(PushNotificationFilter::class);
    }

    public function pushMessagesTotalCount(): int
    {
        if ($this->status === self::STATUS_FINISHED && !$this->total_count) return (int)$this->total_count;
        return $this->hasMany(PushMessage::class, 'push_notification_id', 'id')->count();
    }

    public function pushMessagesTotalSuccess(): int
    {
        if ($this->status === self::STATUS_FINISHED && !$this->total_success) return (int)$this->total_success;
        return $this->pushMessages()->where('status', PushMessage::STATUS_SUCCESS)->count();
    }

    public function pushMessagesTotalError(): int
    {
        if ($this->status === self::STATUS_FINISHED && !$this->total_error) return (int)$this->total_error;
        return $this->pushMessages()->where('status', PushMessage::STATUS_ERROR)->count();
    }

    public function pushMessagesTotalWaiting(): int
    {
        if ($this->status === self::STATUS_FINISHED) return (int)$this->total_waiting;
        return $this->pushMessages()->where('status', PushMessage::STATUS_WAITING)->count();
    }

    public function pushMessages(): HasMany
    {
        return $this->hasMany(PushMessage::class, 'push_notification_id', 'id');
    }

    public function destinationModel(): MorphTo
    {
        return $this->morphTo('destination_model');
    }

    public function scopeIsPast($query): Builder
    {
        $now = now()->format('Y-m-d H:i:s');
        return $query->where('scheduled_at', '<=', $now);
    }

    protected function getGraph(): string
    {
        return 'push_notification'; // the SM config to use
    }
}
