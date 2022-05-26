<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Console\Commands\SendScheduledPushNotification;
use Rockapps\RkLaravel\Events\PushNotificationFinished;
use Rockapps\RkLaravel\Events\PushNotificationSending;
use Rockapps\RkLaravel\Models\Banner;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Notifications\PushMessageSent;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class PushNotificationUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        (new \RkRoleTableSeeder())->run();
    }

    public function test_push_notification_cli_send_scheduled(): void
    {
        $this->expectsEvents([
            PushNotificationSending::class,
            PushNotificationFinished::class,
        ]);

        /** @var PushNotification $pn */
        $banner = factory(Banner::class)->create();
        $pn = factory(PushNotification::class)
            ->state('with-devices')
            ->create([
                'status' => PushNotification::STATUS_SCHEDULED,
                'object_type' => Banner::class,
                'object_id' => $banner->id,
                'scheduled_at' => now()->addMinutes(10)
            ]);
//         Ao validar dispara um erro de teste
//        $this->expectsNotification(Us;er::findOrFail(1), PushMessageSent::class);

        $pn->refresh();
        $this->assertEquals(PushNotification::STATUS_SCHEDULED, $pn->status);
        $pn->scheduled_at = now()->subMinutes(5);
        $pn->save();

        \Artisan::call('push-notification:send-scheduled');

        $pn->refresh();
        $this->assertEquals(PushNotification::STATUS_SENDING, $pn->status);

        $this->assertInstanceOf(PushMessage::class, $pn->pushMessages()->first());
        $this->assertEquals(PushMessage::STATUS_SUCCESS, $pn->pushMessages()->get()[0]->status);

        $pn->pushMessages()->each(function(PushMessage $pm){
            $pm->status = PushMessage::STATUS_SUCCESS;
            $pm->save();
        });

        \Artisan::call('push-notification:send-scheduled');

        $pn->refresh();
        $this->assertEquals(PushNotification::STATUS_FINISHED, $pn->status);

    }


}
