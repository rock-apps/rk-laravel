<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Models\ModelBase;

/**
 * App\Models\Sample
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sample newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sample newQuery()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\Sample onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Sample query()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\Sample withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\App\Models\Sample withoutTrashed()
 * @mixin \Eloquent
 */
class Sample extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Notifiable;
}
