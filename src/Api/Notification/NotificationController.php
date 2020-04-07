<?php

namespace App\Api\V1\Controllers\Notification;

use App\Api\V1\Controllers\ApiController;
//use App\Api\V1\Requests\Notification\NotificationFinishRequest;
//use App\Api\V1\Requests\Notification\NotificationSaveRequest;
//use App\Api\V1\Requests\Notification\NotificationReviewSaveRequest;
//use App\Helpers\Sentry;
//use App\Models\Notification;
//use App\Transformers\NotificationFullTransformer;
//use Illuminate\Http\Response;

/**
 * @resource Notification
 * @group Notifications
 *
 * Notification API Requests
 *
 */
class NotificationController extends ApiController
{
    public function index()
    {
//        $query = Notification::query();
        $user = \Auth::getUser();

//
//        if ($user->hasRole('customer')) {
//            $query->where('customer_id', $user->id);
//        }
//        if ($user->hasRole('broder')) {
//            $query->where('broder_id', $user->id);
//        }
//
//        $query->notificationBy('due_at', 'desc');
//
//        $notifications = $query->get();


        return $this->showAll($user->notifications);
    }

    public function indexUnread()
    {
//        $notifications = Notification::where('status', Notification::STATUS_WAITING_BRODER)
//            ->whereNull('broder_id')
//            ->get();
        $user = \Auth::getUser();

        return $this->showAll($user->notifications);
    }
//
//    public function markAsRead($id)
//    {
//        \DB::beginTransaction();
//        /** @var Notification $notification */
//        $notification = Notification::findOrFail($id);
//
//        $notification->broderAssign(\Auth::getUser());
//        \DB::commit();
//        return $this->showOne($notification, 200,NotificationFullTransformer::class);
//    }

}
