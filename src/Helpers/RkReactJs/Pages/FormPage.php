<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasPagePropsTrait;

    const ON_SUBMIT_GO_BACK = 'GO_BACK'; // Ao salvar, volta para a página principal
    const ON_SUBMIT_REFRESH_WITH_ID = 'ON_SUBMIT_REFRESH_WITH_ID'; // Ao salvar, incluir o id na url
    const ON_SUBMIT_REFRESH = 'ON_SUBMIT_REFRESH'; // Salvar e criar novo
    const ON_SUBMIT_GO_TO = 'ON_SUBMIT_GO_TO'; // Salvar e navegar par aoutra página

    public function __construct(array $rules, $onSubmit = self::ON_SUBMIT_GO_BACK, $onSubmitGoTo = null)
    {
        $this->main_component = self::MAIN_COMP_FORM;
        $this->rules = $rules;
        $this->setPageProps([
            'onSubmit' => $onSubmit,
            'onSubmitGoTo' => $onSubmitGoTo
        ]);
    }

    public function validation(): void
    {
        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

        if(!$this->pageProps['onSubmit'])
            throw new ResourceException('pageProps[onSubmit] não definido');

        if($this->pageProps['onSubmit'] ===self::ON_SUBMIT_GO_TO && !$this->pageProps['onSubmitGoTo'])
            throw new ResourceException('pageProps[onSubmitGoTo] precisa ser definido ao utilizar onSubmit=ON_SUBMIT_GO_TO');
    }

}
