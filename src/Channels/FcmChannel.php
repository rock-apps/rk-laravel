<?php

namespace Rockapps\RkLaravel\Channels;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Exception\FirebaseException;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Message;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;
use NotificationChannels\Fcm\Exceptions\CouldNotSendNotification;
use NotificationChannels\Fcm\FcmMessage;
use ReflectionException;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\UserDevice;
use Rockapps\RkLaravel\Notifications\PushMessageSent;
use Throwable;

class FcmChannel
{
    const MAX_TOKEN_PER_REQUEST = 500;

    /**
     * @var \Illuminate\Contracts\Events\Dispatcher
     */
    protected $events;
    /**
     * @var string|null
     */
    protected $fcmProject = null;

    /**
     * FcmChannel constructor.
     *
     * @param \Illuminate\Contracts\Events\Dispatcher $dispatcher
     */
    public function __construct(Dispatcher $dispatcher)
    {
        $this->events = $dispatcher;
    }

    /**
     * Send the given notification.
     *
     * @param mixed $notifiable
     * @param \Illuminate\Notifications\Notification|PushMessageSent $notification
     * @return array
     *
     * @throws \NotificationChannels\Fcm\Exceptions\CouldNotSendNotification
     * @throws FirebaseException
     * @noinspection SlowArrayOperationsInLoopInspection
     */
    public function send($notifiable, Notification $notification): array
    {
        $token = $notifiable->routeNotificationFor('fcm', $notification);

//        dump($token); //array ou string

        if (empty($token)) {
            return [];
        }

        // Get the message from the notification class
        $fcmMessage = $notification->toFcm($notifiable);

        if (!$fcmMessage instanceof Message) {
            throw CouldNotSendNotification::invalidMessage();
        }

        $this->fcmProject = null;
        if (method_exists($notification, 'fcmProject')) {
            $this->fcmProject = $notification->fcmProject($notifiable, $fcmMessage);
        }

        $responses = [];

        try {
            if (is_array($token)) {
                // Use multicast when there are multiple recipients
                $partialTokens = array_chunk($token, self::MAX_TOKEN_PER_REQUEST, false);
                foreach ($partialTokens as $tokens) {
                    $responses[] = $this->sendToFcmMulticast($fcmMessage, $tokens);
                }
            } else {
                $responses[] = $this->sendToFcm($fcmMessage, $token);
            }
        } catch (MessagingException $exception) {
            dump($exception);
            $this->failedNotification($notifiable, $notification, $exception);
            throw CouldNotSendNotification::serviceRespondedWithAnError($exception);
        }


        $invalid_tokens = [];
        $valid_tokens = [];

        foreach ($responses as $response) {
            if ($response instanceof MulticastSendReport) {
                $invalid_tokens = array_merge($invalid_tokens, $response->invalidTokens(), $response->unknownTokens());
                $valid_tokens = array_merge($valid_tokens, $response->validTokens());

                $response->failures()->map(function (SendReport $report) {
                    $this->processFailureResponse($report);
                });
            }
            if ($response instanceof SendReport) {
                if ($response->isFailure()) {
                    $invalid_tokens[] = $response->target()->value();
                    $this->processFailureResponse($report);
                } else {
                    $valid_tokens[] = $response->target()->value();
                }
            }
        }

        $devices_error = UserDevice::whereIn('registration_id', $invalid_tokens)->get();
        $devices_success = UserDevice::whereIn('registration_id', $valid_tokens)->get();

        if (isset($notification->pushNotification)) {
            PushMessage::whereIn('user_device_id', $devices_error->pluck('id')->toArray())
                ->where('push_notification_id', $notification->pushNotification->id)
                ->update([
                    'sent_at' => now(),
                    'status' => PushMessage::STATUS_ERROR
                ]);
            PushMessage::whereIn('user_device_id', $devices_success->pluck('id')->toArray())
                ->where('push_notification_id', $notification->pushNotification->id)
                ->update([
                    'sent_at' => now(),
                    'status' => PushMessage::STATUS_SUCCESS
                ]);
        }

        UserDevice::whereIn('registration_id', $invalid_tokens)
            ->where('provider', 'fcm')
            ->delete();

        return $responses;
    }

    /**
     * @param $fcmMessage
     * @param array $tokens
     * @return \Kreait\Firebase\Messaging\MulticastSendReport
     *
     * @throws \Kreait\Firebase\Exception\MessagingException
     * @throws FirebaseException
     */
    protected function sendToFcmMulticast($fcmMessage, array $tokens): MulticastSendReport
    {
        return $this->messaging()->sendMulticast($fcmMessage, $tokens);
    }

    /**
     * @return Messaging
     */
    protected function messaging(): Messaging
    {
        try {
            $messaging = app('firebase.manager')->project($this->fcmProject)->messaging();
        } catch (BindingResolutionException $e) {
            $messaging = app('firebase.messaging');
        } catch (ReflectionException $e) {
            $messaging = app('firebase.messaging');
        }

        return $messaging;
    }

    /**
     * @param \Kreait\Firebase\Messaging\Message $fcmMessage
     * @param $token
     * @return array
     *
     * @throws \Kreait\Firebase\Exception\MessagingException
     * @throws FirebaseException
     */
    protected function sendToFcm(Message $fcmMessage, $token): array
    {
        if ($fcmMessage instanceof CloudMessage) {
            $fcmMessage = $fcmMessage->withChangedTarget('token', $token);
        }

        if ($fcmMessage instanceof FcmMessage) {
            $fcmMessage->setToken($token);
        }

        return $this->messaging()->send($fcmMessage);
    }

    /**
     * Dispatch failed event.
     *
     * @param mixed $notifiable
     * @param \Illuminate\Notifications\Notification $notification
     * @param \Throwable $exception
     * @return array|null
     */
    protected function failedNotification($notifiable, Notification $notification, Throwable $exception): ?array
    {
        return $this->events->dispatch(
            new NotificationFailed(
                $notifiable,
                $notification,
                self::class,
                [
                    'message' => $exception->getMessage(),
                    'exception' => $exception,
                ]
            )
        );
    }

    private function processFailureResponse(SendReport $report)
    {
//        $token = $report->target()->value();
//        dump($a->message()->jsonSerialize());

        if (\App::runningInConsole()) {
            dump($report->error()->getMessage());
        }
    }
}
