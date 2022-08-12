<?php

namespace Rockapps\RkLaravel\Models;

use Bramus\Monolog\Formatter\ColoredLineFormatter;
use EloquentFilter\Filterable;
use Iben\Statable\Statable;
use Illuminate\Validation\Rule;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\ModelFilters\JobRunFilter;
use Rockapps\RkLaravel\Notifications\JobRun\JobRunUpdateProgress;
use Rockapps\RkLaravel\Traits\States\JobRunStateTrait;
use Rockapps\RkLaravel\Transformers\JobRunTransformer;

/**
 * Rockapps\RkLaravel\Models\JobRun
 *
 * @property int $id
 * @property string $name
 * @property string $status
 * @property string|null $owner_type
 * @property int|null $owner_id
 * @property string|null $related_type
 * @property int|null $related_id
 * @property int|null $duration
 * @property string|null $log
 * @property string|null $description
 * @property string|null $error
 * @property float|null $progress
 * @property array|null $progress_text
 * @property bool $log_echo
 * @property string $log_name
 * @property string|null $log_file
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $finished_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $owner
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $related
 * @property-read \Illuminate\Database\Eloquent\Collection|\Iben\Statable\Models\StateHistory[] $stateHistory
 * @property-read int|null $state_history_count
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun query()
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereError($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereFinishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereLog($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereLogEcho($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereLogFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereLogName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereOwnerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereProgress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereProgressText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereRelatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereRelatedType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobRun whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class JobRun extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use Auditable, Statable, Filterable;
    use JobRunStateTrait;

    public const STATUS_CREATED = 'CREATED';
    public const STATUS_ONGOING = 'ONGOING';
    public const STATUS_FINISHED = 'FINISHED';
    public const STATUS_FAILED = 'FAILED';

    public Logger $logger;

    public string $transformer = JobRunTransformer::class;

    protected $table = 'job_run';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
        'duration' => 'int',
        'id' => 'int',
        'log_echo' => 'bool',
        'owner_id' => 'int',
        'progress' => 'float',
        'related_id' => 'int',
        ###### REPLACE-CASTS-END ######
        'progress_text' => 'array',
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
        'created_at',
        'finished_at',
        'started_at',
        'updated_at',
        ###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
        'description',
        'duration',
        'error',
        'finished_at',
        'log',
        'log_echo',
        'log_file',
        'log_name',
        'name',
        'owner_id',
        'owner_type',
        'progress',
        'progress_text',
        'related_id',
        'related_type',
        'started_at',
        'status',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
        'description' => 'nullable',
        'duration' => 'nullable|numeric',
        'error' => 'nullable',
        'finished_at' => 'nullable|date',
        'log' => 'nullable',
        'log_echo' => 'required|bool',
        'log_file' => 'nullable',
        'log_name' => 'required',
        'name' => 'required',
        'owner_id' => 'nullable|numeric',
        'owner_type' => 'nullable',
        'progress' => 'nullable|numeric',
        'progress_text' => 'nullable',
        'related_id' => 'nullable|numeric',
        'related_type' => 'nullable',
        'started_at' => 'nullable|date',
        'status' => 'required',
        ###### REPLACE-RULES-END ######
        'progress_text' => 'nullable|array',
    ];

    protected $guarded = [];
    protected $attributes = [
        'status' => self::STATUS_CREATED,
        'progress' => 0,
        'log_echo' => false,
        'log_name' => 'DEFAULT',
    ];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o JobRun.',
        'error.not_found' => 'JobRun não encontrado.',
    ];

    public static function boot()
    {
        parent::boot();

        self::saved(function (JobRun $job_run) {
            $job_run->getLogger();
        });
        self::retrieved(function (JobRun $job_run) {
            $job_run->getLogger();
        });
    }

    /**
     * @return Logger
     * @throws \Exception
     */
    public function getLogger()
    {
        if (!$this->log_file) {
            $this->log_file = storage_path('/logs/' . now()->format('Ymd_His') . '_job_run.' . $this->id . '.log');
        }

        $this->logger = new Logger($this->log_name);
        $this->logger->pushHandler(new StreamHandler($this->log_file));

        if ($this->log_echo) {
            $streamHandler = new StreamHandler('php://stdout', Logger::DEBUG);
            $streamHandler->setFormatter(new ColoredLineFormatter());
            $this->logger->pushHandler($streamHandler);
        }

        return $this->logger;
    }

    public function validate(array $rules = array()): bool
    {
        $rules['status'] = Rule::in([
            self::STATUS_CREATED,
            self::STATUS_ONGOING,
            self::STATUS_FINISHED,
            self::STATUS_FAILED,
        ]);

        if ($this->started_at && $this->finished_at && $this->started_at->greaterThan($this->finished_at)) {
            throw new ResourceException('A data de início precisa ser menor do que a de encerramento');
        }

        return parent::validate($rules);
    }

    public function updateProgress(float $value, $text = '', $add_progress = true)
    {
        $value = \round($value, 2);
        if ($value > 100) {
            $value = 100;
        }

        if ($add_progress) {
            $text = "$text ($value%)";
        }

        $this->progress = $value;
        if ($text) {
            $progress_text = $this->progress_text;
            $progress_text[now()->format('Y-m-d H:i:s.u')] = $text;
            $this->progress_text = $progress_text;
            $this->logInfo($text);
        }

        $this->save();

        /** @var JobRunUpdateProgress $event */
        $event = config('rk-laravel.job_run.notification_update_progress', JobRunUpdateProgress::class);
        if ($event) {
            event(new $event($this));
        }
    }

    public function logInfo($message, array $context = [])
    {
        $this->logger->info($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function appendProgressText($text)
    {
        $progress_text = $this->progress_text;
        $progress_text[(string)now()] = $text;
        $this->progress_text = $progress_text;
        $this->save();
    }

    public function owner()
    {
        return $this->morphTo('owner');
    }

    public function related()
    {
        return $this->morphTo('related');
    }

    public function logError($message, array $context = [])
    {
        $this->logger->error($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function logWarn($message, array $context = [])
    {
        $this->logger->warn($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function logDebug($message, array $context = [])
    {
        $this->logger->debug($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function logNotice($message, array $context = [])
    {
        $this->logger->notice($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function logAlert($message, array $context = [])
    {
        $this->logger->alert($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function logCritical($message, array $context = [])
    {
        $this->logger->critical($message, $context);
        $this->log = file_get_contents($this->log_file);
        $this->save();
    }

    public function modelFilter()
    {
        return $this->provideFilter(JobRunFilter::class);
    }

    public function getGraph()
    {
        return 'jobrun';
    }
}
