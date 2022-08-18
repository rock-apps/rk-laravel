<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasPagePropsTrait;
    use HasModalsPageTrait;

    const ON_SUBMIT_GO_BACK = 'GO_BACK'; // Ao salvar, volta para a página principal
    const ON_SUBMIT_REFRESH_WITH_KEY = 'ON_SUBMIT_REFRESH_WITH_KEY'; // Ao salvar, incluir o id na url
    const ON_SUBMIT_DO_NOTHING = 'ON_SUBMIT_DO_NOTHING';
    const ON_SUBMIT_GO_TO = 'ON_SUBMIT_GO_TO'; // Salvar e navegar para outra página
    const ON_SUBMIT_CLOSE_MODAL = 'ON_SUBMIT_CLOSE_MODAL';

    public function __construct(array $rules, $onSubmit = self::ON_SUBMIT_GO_BACK)
    {
        $this->main_component = self::MAIN_COMP_FORM;
        $this->rules = $rules;
        $this->setPageProps([
            'onSubmit' => $onSubmit,
            'onSubmitGoTo'=>null,
            'onSubmitKeyParam' => null,
        ]);
    }

    public function setOnSubmitDoNothing()
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_DO_NOTHING,
        ]);
    }

    public function setOnSubmitGoTo($url)
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_GO_TO,
            'onSubmitGoTo' => $url,
        ]);
    }

    public function setOnSubmitCloseModal(string $modal_field)
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_CLOSE_MODAL,
            'modalField' => $modal_field,
        ]);
    }

    public function setOnSubmitRefreshWithKey(string $url, string $keyParams = 'id')
    {
        $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_REFRESH_WITH_KEY,
            'onSubmitGoTo' => $url,
            'onSubmitKeyParam' => [$keyParams],
        ]);
        return $this;
    }

    public function setOnSubmitRefreshWithKeyMultiple(string $url, array $keyParams)
    {
        $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_REFRESH_WITH_KEY,
            'onSubmitGoTo' => $url,
            'onSubmitKeyParam' => $keyParams,
        ]);
        return $this;
    }

    public function validation(): void
    {
        if (!$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

        if (!isset($this->pageProps['onSubmit']))
            throw new ResourceException('pageProps[onSubmit] não definido');

        if ($this->pageProps['onSubmit'] === self::ON_SUBMIT_GO_TO && !$this->pageProps['onSubmitGoTo'])
            throw new ResourceException('pageProps[onSubmitGoTo] precisa ser definido ao utilizar onSubmit=ON_SUBMIT_GO_TO');

        if ($this->pageProps['onSubmit'] === self::ON_SUBMIT_REFRESH_WITH_KEY) {
            $url = $this->pageProps['onSubmitGoTo'];
            $keyParams = $this->pageProps['onSubmitKeyParam'];
            if(!$keyParams ||!$url) throw new ResourceException('É necessário executar o método setOnSubmitRefreshWithKey para o tipo '.self::ON_SUBMIT_REFRESH_WITH_KEY);

            $elements = count(explode('::', $url));
            if($elements === 1 ) throw new ResourceException('É necessário passar ao menos um parâmetro (::) na url');

            if (($elements - 1) !== count($keyParams)) {
                $kp = implode(',', $keyParams);
                throw new ResourceException("A quantidade de parâmetros na url ($url) é diferente dos parâmetros enviados ($kp)" . count(explode('::', $url)) . count($keyParams));
            }
        }

    }

}
