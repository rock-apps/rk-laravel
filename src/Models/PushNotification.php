<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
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
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Model|\Eloquent $destinationModel
 * @property-read Collection|\Rockapps\RkLaravel\Models\PushMessage[] $pushMessages
 * @property-read int|null $push_messages_count
 * @property-read Collection|StateHistory[] $stateHistory
 * @property-read int|null $state_history_count
 * @method static Builder|ModelBase filter($input = [], $filter = null)
 * @method static Builder|PushNotification isPast()
 * @method static Builder|PushNotification newModelQuery()
 * @method static Builder|PushNotification newQuery()
 * @method static \Illuminate\Database\Query\Builder|PushNotification onlyTrashed()
 * @method static Builder|ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|PushNotification query()
 * @method static Builder|ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|ModelBase whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|PushNotification withTrashed()
 * @method static \Illuminate\Database\Query\Builder|PushNotification withoutTrashed()
 * @mixin Eloquent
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
 * @property string|null $destination_model_type
 * @property int|null $destination_model_id
 * @property int|null $total_count
 * @property int|null $total_error
 * @property int|null $total_success
 * @property int|null $total_waiting
 * @property float|null $total_perc
 * @method static Builder|PushNotification whereBody($value)
 * @method static Builder|PushNotification whereChannel($value)
 * @method static Builder|PushNotification whereCreatedAt($value)
 * @method static Builder|PushNotification whereDeletedAt($value)
 * @method static Builder|PushNotification whereDestination($value)
 * @method static Builder|PushNotification whereDestinationModelId($value)
 * @method static Builder|PushNotification whereDestinationModelType($value)
 * @method static Builder|PushNotification whereFinishedAt($value)
 * @method static Builder|PushNotification whereId($value)
 * @method static Builder|PushNotification whereName($value)
 * @method static Builder|PushNotification whereObjectId($value)
 * @method static Builder|PushNotification whereObjectType($value)
 * @method static Builder|PushNotification whereScheduledAt($value)
 * @method static Builder|PushNotification whereStartedAt($value)
 * @method static Builder|PushNotification whereStatus($value)
 * @method static Builder|PushNotification whereTitle($value)
 * @method static Builder|PushNotification whereTotalCount($value)
 * @method static Builder|PushNotification whereTotalError($value)
 * @method static Builder|PushNotification whereTotalPerc($value)
 * @method static Builder|PushNotification whereTotalSuccess($value)
 * @method static Builder|PushNotification whereTotalWaiting($value)
 * @method static Builder|PushNotification whereType($value)
 * @method static Builder|PushNotification whereUpdatedAt($value)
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
		'body' => 'nullable|max:191',
		'channel' => 'required|max:191',
		'destination' => 'required|max:191',
		'destination_model_id' => 'nullable|numeric',
		'destination_model_type' => 'nullable|max:191',
		'finished_at' => 'nullable|date',
		'name' => 'required|max:191',
		'object_id' => 'nullable|numeric',
		'object_type' => 'nullable|max:191',
		'scheduled_at' => 'required|date',
		'started_at' => 'nullable|date',
		'status' => 'required|max:191',
		'title' => 'required|max:191',
		'total_count' => 'nullable|numeric',
		'total_error' => 'nullable|numeric',
		'total_perc' => 'nullable|numeric',
		'total_success' => 'nullable|numeric',
		'total_waiting' => 'nullable|numeric',
		'type' => 'required|max:191',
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
        if ($this->status === self::STATUS_FINISHED && !$this->total_count) {
            return (int)$this->total_count;
        }

        // O catch abaixo foi criado somente para ajustar o ide-models que verifica a relação antes da criaçã oda tabela
        try {
            return $this->hasMany(PushMessage::class, 'push_notification_id', 'id')->count();
        }catch (\Exception $e) {

        }
        return 0;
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
