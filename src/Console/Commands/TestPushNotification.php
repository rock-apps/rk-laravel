<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Services\PushNotificationService;

class TestPushNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'push-notification:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test push notification';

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
     * @throws \Exception
     */
    public function handle()
    {
        $service = config('rk-laravel.push_notification.service', PushNotificationService::class);

        $destination = $this->choice(
            'Digite o destinatário',
            $service::destinations()->map(function ($op) {
                return $op['key'];
            })->toArray(),
            'USERS_ALL'
        );

        $this->comment('Teste de envio de Push');
        $this->comment('Dados de autenticação: ' . env('FIREBASE_CREDENTIALS'));
        if (!file_exists(env('FIREBASE_CREDENTIALS'))) {
            $this->danger('Credenciais não encontradas');
        } else {
            $this->info('Credenciais encontradas!');
        }

        DB::beginTransaction();

        $date = date('Y-m-d H:i:s');

        $this->comment("Criando a Push Notification " . $date);

        $pn = PushNotification::create([
            'body' => 'Teste de envio de push ' . $date,
            'channel' => PushNotification::CHANNEL_PUSH,
            'destination' => $destination,
//        'destination_model_id',
//        'destination_model_type',
            'name' => 'Teste Push ' . $date,
//        'object_id',
//        'object_type',
            'scheduled_at' => now(),
            'status' => PushNotification::STATUS_SCHEDULED,
            'title' => 'Título Push ' . $date,
            'type' => 'PUSH',
        ]);

        $this->comment("Push Notification #$pn->id criada");

        $this->comment("Iniciando envios");
        $pn->apply(PushNotification::STATUS_SENDING);
        $pn->save();

        $pms = $pn->pushMessages()
            ->where('status', PushMessage::STATUS_WAITING)
            ->get();

        DB::commit();

        if ($pms->count() === 0 && $pn->canApply(PushNotification::STATUS_FINISHED)) {
            $this->comment("Encerrando a Push Notification");
            try {
                $pn->apply(PushNotification::STATUS_FINISHED);
                $pn->save();
            } catch (\Exception $e) {
                \Sentry::captureException($e);
            }
        }

        return 0;
    }
}
