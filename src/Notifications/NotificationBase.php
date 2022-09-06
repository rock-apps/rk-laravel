<?php

namespace Rockapps\RkLaravel\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use Rockapps\RkLaravel\Helpers\Convertions;

class NotificationBase extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param string $title
     * @param string $body
     * @param Model $model //\get_class($this->order)
     * @param string $url Url utilizada para o link na plataforma web  //RkReactRoutes::ORDER . '/' . $this->order->id
     * @param string $method Método utilizado para acesso em aplicativos
     * @param string $created_at
     * @return array
     */
    public function buildArray(
        $title,
        $body = null,
        $model = null,
        $url = null,
        $method = 'view',
        ?array $extra = [],
        $created_at = null
    ) {
        return Convertions::filterNotNull(
            \array_merge([
                'title' => $title,
                'body' => $body,
                'action_model' => $model ? \get_class($model) : null,
                'action_id' => $model ? $model->id : null,
                'action_url' => $url,
                'action_method' => $method,
                'created_at' => $created_at ?: (string)Carbon::now(),
            ], $extra)
        );
    }

    /**
     * @param string $title
     * @param string $body
     * @param Model $model //\get_class($this->order)
     * @param string $url Url utilizada para o link na plataforma web  //RkReactRoutes::ORDER . '/' . $this->order->id
     * @param string $method Método utilizado para acesso em aplicativos
     * @param string $created_at
     * @return array
     */
    public function buildArrayIcon(
        $title,
        $body = null,
        $model = null,
        $url = null,
        $method = 'view',
        $icon_name = 'exclamation-square',
        $icon_size = 40,
        $icon_color = 'blue',
        ?array $extra = [],
        $created_at = null
    ) {
        return Convertions::filterNotNull(
            \array_merge([
                'title' => $title,
                'body' => $body,
                'icon_name' => $icon_name,
                'icon_size' => $icon_size,
                'icon_color' => $icon_color,
                'action_model' => $model ? \get_class($model) : null,
                'action_id' => $model ? $model->id : null,
                'action_url' => $url,
                'action_method' => $method,
                'created_at' => $created_at ?: (string)Carbon::now(),
            ], $extra)
        );
    }
}
