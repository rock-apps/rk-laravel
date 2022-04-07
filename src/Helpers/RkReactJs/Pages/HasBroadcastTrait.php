<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;

trait HasBroadcastTrait
{
    public Collection $broadcastProps;

    public function addBroadcastListener(string $channel, array $props = [])
    {
        if (!isset($this->broadcastProps)) {
            $this->broadcastProps = collect([]);
        }

        $props['channel'] = $channel;

        $this->broadcastProps->merge($props);

        return $this;
    }

}
