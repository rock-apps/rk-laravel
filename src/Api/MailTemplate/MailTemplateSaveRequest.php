<?php

namespace Rockapps\RkLaravel\Api\MailTemplate;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Html;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\MailTemplate;

/**
###### REPLACE-SAVE-REQUEST-ANOTATION-START ######
 * @bodyParam mailable string
 * @bodyParam name string
 * @bodyParam type string
 * @bodyParam substitutions string
 * @bodyParam subject string
 * @bodyParam html_template string
 * @bodyParam text_template string
 * @bodyParam medias_upload nullable
 * ###### REPLACE-SAVE-REQUEST-ANOTATION-END ######
 */
class MailTemplateSaveRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de Templates de E-mails"))
            ->setForm("/mail-templates", MailTemplate::factory([], 1, [], false)->toArray(), "mail_templates")
            ->addComponents([
                Input::createString("name", "Nome")->setColsMedium(),
                Input::createString("subject", "Título")->setColsMedium(),
                Input::createString("type", "Tipo")->setColsMedium(),
                Input::createString("mailable", "Mailable")->setDisabled(true),
                Html::create("html_template", "Conteúdo")->setColsFullWidth(),
                Html::create("substitutions", "Substituições")->setColsFullWidth()->setDisabled(true),
            ]);
    }
}

