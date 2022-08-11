<?php

namespace Rockapps\RkLaravel\Traits\States;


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
            JobRun::STATUS_CANCELED,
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
            JobRun::STATUS_CANCELED => [
                'from' => [JobRun::STATUS_ONGOING, JobRun::STATUS_CREATED],
                'to' => JobRun::STATUS_CANCELED,
            ],
        ],
        'callbacks' => [
            'after' => [
                'history' => [
                    'do' => JobRun::class . '@storeHistory',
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
        \Rockapps\RkLaravel\Helpers\StateHistoryManager::storeHistory($transitionEvent);
        $sm = $transitionEvent->getStateMachine();
        /** @var JobRun $job_run */
        $job_run = $sm->getObject();

//        switch ($transitionEvent->getTransition()) {
////            case Match::STATUS_PLANNED:
//            case Match::STATUS_AWAITING_PRESENCE:
//
//                if ($match->anchor_presence && $match->supplier_presence) {
//                    $match->apply(Match::STATUS_CONFIRMED);
//                    $match->save();
//                }
//                break;
//
//            case Match::STATUS_CONFIRMED:
//
//                event(new MatchConfirmed($match));
//                break;
//            case Match::STATUS_ONGOING:
//                event(new MatchOngoing($match));
//                break;
//            case Match::STATUS_FINISHED:
//                event(new MatchFinished($match));
//                break;
//            case Match::STATUS_CANCELED:
//                event(new MatchCanceled($match));
//                break;
//            default:
//                break;
//        }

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
                    case JobRun::STATUS_CANCELED:
                        $label = 'Cancelado';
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
        $this->logInfo('Finalizado em ' . $this->finished_at->diffForHumans($this->started_at));
    }

    public function CANCELLED()
    {
    }

    public function FAILED()
    {
    }
}
