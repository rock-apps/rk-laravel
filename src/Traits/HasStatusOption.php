<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\ConfigOption;

trait HasStatusOption
{

    public function statusOption(): HasOne
    {
        return $this->hasOne(ConfigOption::class, 'id', 'status_id');
    }

    public function applyStatusId($id): bool
    {
        if (!defined('self::STATUS_CONSTANT')) {
            throw new ResourceException('É necessário configurar a variável $STATUS_CONSTANT');
        }

        /** @var ConfigOption $status */
        $status = ConfigOption::where('type',self::STATUS_CONSTANT)
            ->where('id',$id)
            ->firstOrFail();

        $this->status_id = $status->id;

        $status_actual_name = $this->statusOption->name ?? null;

        $transition = Str::upper($status->short_name);
        if (!$this->canApply($transition)) {
            throw new ResourceException(
                "O pedido não pode assumir o status de $status->name. Status atual $status_actual_name."
            );
        }

        // Métodos copiados do Stateable->apply()
        if ($this->getKey() === null && $this->saveBeforeTransition()) {
            $this->save();
        }

        return $this->stateMachine()->apply($transition);
    }

    public function getValidatedStatusWithShortName(?string $status_short_name = null): ConfigOption
    {
        if (!defined('self::STATUS_CONSTANT')) {
            throw new ResourceException('É necessário configurar a variável $STATUS_CONSTANT');
        }

        return ConfigOption::whereType(self::STATUS_CONSTANT)
            ->where('short_name', $status_short_name ?: $this->status)
            ->firstOrFail();
    }

    public function getValidatedStatusWithId(?int $id = null): ConfigOption
    {
        if (!defined('self::STATUS_CONSTANT')) {
            throw new ResourceException('É necessário configurar a variável $STATUS_CONSTANT');
        }

        return ConfigOption::whereType(self::STATUS_CONSTANT)
            ->where('id', $id ?: $this->status_id)
            ->firstOrFail();
    }

    public static function getStatusByShortName(string $short_name): ConfigOption
    {
        if (!defined('self::STATUS_CONSTANT')) {
            throw new ResourceException('É necessário configurar a variável $STATUS_CONSTANT');
        }

        return ConfigOption::whereType(self::STATUS_CONSTANT)
            ->where('short_name', $short_name)
            ->firstOrFail();
    }

}
