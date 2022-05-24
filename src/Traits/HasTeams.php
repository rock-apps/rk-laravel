<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Rockapps\RkLaravel\Models\Team;

trait HasTeams
{
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user', 'user_id', 'team_id');
    }
}
