<?php

namespace App\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMe;
use Rockapps\RkLaravel\Models\Payment;

class UpdateProcessingPayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payment:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update payments with status processing';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     */
    public function handle()
    {
        //
        $payments = Payment::query()
            ->where('status',Payment::STATUS_PROCESSING)
            ->whereIn('gateway',[Payment::GATEWAY_PAGARME_CC,Payment::GATEWAY_PAGARME_BOLETO])
            ->get();

        DB::beginTransaction();
        foreach ($payments as $payment) {
            /** @var Payment $payment */

            $transactions = PagarMe::initApi()->transactions()->get(['id' => $payment->pgm_transaction_id]);

            if ($transactions->authorized_amount) {
                $payment->value = $transactions->authorized_amount / 100;
//                $payment->saveOrException();
            }
            $status = Str::upper($transactions->status);
            if ($payment->status !== $status) {
                $payment->apply($status);
                $payment->save();
            }
        }
        DB::commit();

        return 0;
    }
}
