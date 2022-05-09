<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

class FormSinglePage extends FormPage
{
    /** @noinspection MagicMethodsValidityInspection
     * @noinspection PhpMissingParentConstructorInspection
     */
    public function __construct(array $rules, $onSubmit = self::ON_SUBMIT_GO_BACK)
    {
        $this->main_component = self::MAIN_COMP_FORM_SINGLE;
        $this->rules = $rules;
        $this->setPageProps([
            'onSubmit' => $onSubmit,
            'onSubmitGoTo'=>null,
            'onSubmitKeyParam'=>null,
        ]);

    }

}
