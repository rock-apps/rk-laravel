<?php

namespace Rockapps\RkLaravel\Traits\States;

use Rockapps\RkLaravel\Events\JobRun\JobRunFailed;
use Rockapps\RkLaravel\Events\JobRun\JobRunFinished;
use Rockapps\RkLaravel\Events\JobRun\JobRunOngoing;
use Rockapps\RkLaravel\Helpers\StateHistoryManager;
use Rockapps\RkLaravel\Models\JobRun;
use SM\Event\TransitionEvent;

trait JobRunStateTrait
{
    public static $state_machine = [
        'class' => JobRun::class,
        'graph' => 'jobrun',
        'property_path' => 'status',
        'states' => [
            JobRun::STATUS_CREATED,
            JobRun::STATUS_ONGOING,
            JobRun::STATUS_FINISHED,
            JobRun::STATUS_FAILED,
        ],

        // list of all possible transitions
        'transitions' => [
            JobRun::STATUS_ONGOING => [
                'from' => [JobRun::STATUS_CREATED],
                'to' => JobRun::STATUS_ONGOING,
            ],
            JobRun::STATUS_FINISHED => [
                'from' => [JobRun::STATUS_CREATED, JobRun::STATUS_ONGOING],
                'to' => JobRun::STATUS_FINISHED,
            ],
            JobRun::STATUS_FAILED => [
                'from' => [JobRun::STATUS_CREATED, JobRun::STATUS_ONGOING],
                'to' => JobRun::STATUS_FAILED,
            ],
        ],
        'callbacks' => [
            'after' => [
                'history' => [
                    'do' => JobRun::class . '@storeHistory',
                ],

                JobRun::STATUS_ONGOING => [
                    'on' => JobRun::STATUS_ONGOING,
                    'do' => self::class . '@afterSENDING',
                    'args' => ['object', 'event'],
                ],

                JobRun::STATUS_FAILED => [
                    'on' => JobRun::STATUS_FAILED,
                    'do' => self::class . '@afterFAILED',
                    'args' => ['object', 'event'],
                ],

                JobRun::STATUS_FINISHED => [
                    'on' => JobRun::STATUS_FINISHED,
                    'do' => self::class . '@afterFINISHED',
                    'args' => ['object', 'event'],
                ],
            ],
            'before' => [
                'before_history' => [
                    'do' => '\Rockapps\RkLaravel\Helpers\StateHistoryManager@actionTransition',
                ],
            ],
        ],
    ];

    /**
     * @param TransitionEvent $transitionEvent
     */
    public static function storeHistory(TransitionEvent $transitionEvent)
    {
        StateHistoryManager::storeHistory($transitionEvent);
        $sm = $transitionEvent->getStateMachine();
        /** @var JobRun $job_run */
        $job_run = $sm->getObject();

        $event = false;
        switch ($transitionEvent->getTransition()) {
            case JobRun::STATUS_FINISHED:
                $event = config('rk-laravel.job_run.event_finished', JobRunFinished::class);
                break;
            case JobRun::STATUS_FAILED:
                $event = config('rk-laravel.job_run.event_failed', JobRunFailed::class);
                break;
            case JobRun::STATUS_ONGOING:
                $event = config('rk-laravel.job_run.event_ongoing', JobRunOngoing::class);
                break;
            default:
                break;
        }

        if ($event) {
            event(new $event($job_run));
        }
    }

    /**
     * @return array
     */
    public function getNextStates()
    {
        $transitions = collect(JobRun::$state_machine['transitions']);

        $next_states = [];
        foreach ($transitions as $transition => $values) {
            if (in_array($this->status, $values['from'])) {
                $label = null;
                switch ($values['to']) {
                    case JobRun::STATUS_ONGOING:
                        $label = 'Em Andamento';
                        break;
                    case JobRun::STATUS_FINISHED:
                        $label = 'Encerrado';
                        break;
                    case JobRun::STATUS_FAILED:
                        $label = 'Falhou';
                        break;
                }
                if ($label) {
                    $next_states[] = [
                        'state' => $values['to'],
                        'label' => $label,
                    ];
                }
            }
        }

        return $next_states;
    }

    public function ONGOING()
    {
        $this->started_at = now();
    }

    public function FINISHED()
    {
        $this->finished_at = now();
        $this->progress = 100;
        $this->duration = $this->finished_at->diffInSeconds($this->started_at);
        $this->logInfo('Duração ' . $this->finished_at->diffForHumans($this->started_at));
    }

    public function FAILED()
    {
    }


}
