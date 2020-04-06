<?php

namespace Rockapps\RkLaravel\Models;

use Illuminate\Support\Facades\DB;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Illuminate\Database\Eloquent\Model;
use Sentry\Severity;

class ModelBase extends \LaravelArdent\Ardent\Ardent
{
    public static $rules = [];
    protected $rulesRequest = [];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar.',
        'error.not_found' => 'Registro não encontrado.',
    ];

    public function saveOrException()
    {
        if ($this->errors()->isNotEmpty() || !$this->save()) {
            if (DB::transactionLevel()) {
                DB::rollBack();
            }
            if(config('rk-laravel.sentry.log_validation_messages')) {
                Sentry::capture($this->validationMessages['error.save'], $this->errors(), Severity::DEBUG());
            }
            throw new ResourceException($this->validationMessages['error.save'], $this->errors());
        }
        return true;
    }
}
