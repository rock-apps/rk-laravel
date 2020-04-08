<?php


namespace Rockapps\RkLaravel\Traits\States;

use Rockapps\RkLaravel\Models\Payment;

trait PurchaseableStateTrait
{

    public static $state_machine = [
        // class of your domain object
        'class' => Payment::class,

        // name of the graph (default is "default")
        'graph' => 'payment',

        // property of your object holding the actual state (default is "state")
        'property_path' => 'status',

        // list of all possible states
        'states' => [
            Payment::STATUS_NOT_STARTED,
            Payment::STATUS_WAITING_PAYMENT,
            Payment::STATUS_PROCESSING,
            Payment::STATUS_AUTHORIZED,
            Payment::STATUS_PAID,
            Payment::STATUS_PENDING_REFUND,
            Payment::STATUS_REFUNDED,
            Payment::STATUS_REFUSED,
            Payment::STATUS_CANCELED
        ],

        // list of all possible transitions
        'transitions' => [
            'startRound1' => [
                'from' => [self::STATUS_NOT_STARTED],
                'to' => self::STATUS_ROUND1,
            ],
            'startRound2' => [
                'from' => [self::STATUS_ROUND1],
                'to' => self::STATUS_ROUND2
            ],
            'approved' => [
                'from' => [Payment::STATUS_NOT_STARTED, Payment::STATUS_WAITING_PAYMENT, Payment::STATUS_PROCESSING],
                'to' => self::STATUS_PAID,
            ],
            'refused' => [
                'from' => [Payment::STATUS_NOT_STARTED, Payment::STATUS_WAITING_PAYMENT, Payment::STATUS_PROCESSING],
                'to' => self::STATUS_REFUSED,
            ],
            'cancelled' => [
                'from' => [
                    Payment::STATUS_WAITING_PAYMENT,
                    Payment::STATUS_PROCESSING,
                    Payment::STATUS_NOT_STARTED,
//                    Payment::STATUS_AUTHORIZED,
                    Payment::STATUS_PAID,
//                    Payment::STATUS_PENDING_REFUND,
//                    Payment::STATUS_REFUNDED,
//                    Payment::STATUS_REFUSED,
//                    Payment::STATUS_CANCELED
                ],
                'to' => Payment::STATUS_CANCELED,
            ],
        ],
        'callbacks' => [
//            'after' => [
//                'history' => [
//                    'do' => '\App\Helpers\StateHistoryManager@storeHistory',
//                ],
//            ],

            'before' => [
                'before_history' => [
                    'do' => '\App\Helpers\StateHistoryManager@actionTransition',
                ],
            ],
        ],
    ];

    #TODO: startRound1 para changeRound2

    public function startRound1()
    {
        $round = $this->rounds()->where(['round' => 1])->first();
        $round->apply('go');
        $round->save();
    }

    public function startRound2()
    {
        $round = $this->rounds()->where(['round' => 1])->first();
        $round->apply('finish');
        $round->save();

        $round = $this->rounds()->where(['round' => 2])->first();
        $round->apply('go');
        $round->save();
    }

    public function startRound3()
    {
        $round = $this->rounds()->where(['round' => 2])->first();
        $round->apply('finish');
        $round->save();

        $round = $this->rounds()->where(['round' => 3])->first();
        $round->apply('go');
        $round->save();
    }

    public function result()
    {
        $round = $this->rounds()->where(['round' => 3])->first();
        $round->apply('finish');
        $round->save();

        /** @var Tournament $tournament */
        $tournament = $this->tournament;
        $tournament->show_result_screen = true;
        $tournament->saveOrException();

        (new ResultCombat($this))->result();
        (new DefeatedInsertRanking($this->tournament, $this->defeated))->insertRanking();

        $stage = Stage::where('tournament_id', $this->tournament_id)->whereRaw('`order` = ' . (int)$this->stage->order)->first();
//        $nextStage = Stage::where('tournament_id', $this->tournament_id)->where('order', (int)$this->stage->order + 1)->first();

        /** @var $this Combat */
        if (!$tournament->stageNext()) {
            (new WinnerInsertRanking($tournament, $this->winner))->insertRanking();
        }


        #TODO coloca o id do player nos combats para teste
        (new SetResultCombats($stage))->run();
    }

    public function finish()
    {
        /** @var Tournament $tournament */
        $tournament = $this->tournament;
        $tournament->show_result_screen = false;
        $tournament->saveOrException();
    }
}
