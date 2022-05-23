<?php

namespace Rockapps\RkLaravel\Api\Audit;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * @bodyParam name string required
 */
class AuditSaveRequest extends RequestBase
{
    public function authorize(): bool
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Audits"))
            ->setForm("/audits", [], RkReactRedux::AUDIT)
            ->addComponents([
                Number::createNumber('id', 0, 'id'),
                Input::createString('user_type', 'user_type'),
                Number::createNumber('user_id', 0, 'user_id'),
                Input::createString('event', 'event'),
                Input::createString('auditable_type', 'auditable_type'),
                Number::createNumber('auditable_id', 0, 'auditable_id'),
                Input::createString('old_values', 'old_values'),
                Input::createString('new_values', 'new_values'),
                Input::createString('url', 'url'),
                Input::createString('ip_address', 'ip_address'),
                Input::createString('user_agent', 'user_agent'),
                Input::createString('tags', 'tags'),
            ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
        ];
    }
}

