<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasFormPageTrait;
    use HasPagePropsTrait;
    use HasModalsPageTrait;

    public const ON_SUBMIT_GO_BACK = 'GO_BACK'; // Ao salvar, volta para a página principal
    public const ON_SUBMIT_REFRESH_WITH_KEY = 'ON_SUBMIT_REFRESH_WITH_KEY'; // Ao salvar, incluir o id na url
    public const ON_SUBMIT_DO_NOTHING = 'ON_SUBMIT_DO_NOTHING';
    public const ON_SUBMIT_GO_TO = 'ON_SUBMIT_GO_TO'; // Salvar e navegar para outra página
    public const ON_SUBMIT_CLOSE_MODAL = 'ON_SUBMIT_CLOSE_MODAL';
    public const ON_SUBMIT_REFRESH_ROUTE = 'ON_SUBMIT_REFRESH_ROUTE';
    public const ON_SUBMIT_UPDATE_CUSTOM_PAGE_DATA = 'ON_SUBMIT_UPDATE_CUSTOM_PAGE_DATA';
    public const ON_SUBMIT_UPDATE_STORE_PAGE_DATA = 'ON_SUBMIT_UPDATE_STORE_PAGE_DATA';

    public function __construct(array $rules, $onSubmit = self::ON_SUBMIT_GO_BACK)
    {
        $this->main_component = self::MAIN_COMP_FORM;
        $this->rules = $rules;
        $this->setPageProps([
            'onSubmit' => $onSubmit,
            'onSubmitGoTo' => null,
            'onSubmitKeyParam' => null,
        ]);
        $this->setFetchDataFromUrl(true);
    }

    public function setFetchDataFromUrl(bool $bool): self
    {
        return $this->setPageProps([
            'fetchDataFromUrl' => $bool
        ]);
    }

    public function setOnSubmitDoNothing()
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_DO_NOTHING,
        ]);
    }

    public function setOnSubmitUpdateCustomPageData($modal_field): self
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_UPDATE_CUSTOM_PAGE_DATA,
            'modalField' => $modal_field,
        ]);
    }

    public function setOnSubmitUpdateStorePageData($modal_field, $store_page_redux): self
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_UPDATE_STORE_PAGE_DATA,
            'modalField' => $modal_field,
            'storePageRedux' => $store_page_redux,
        ]);
    }

    public function setOnSubmitGoTo($url): self
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_GO_TO,
            'onSubmitGoTo' => $url,
        ]);
    }

    public function setOnSubmitCloseModal(string $modal_field): self
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_CLOSE_MODAL,
            'modalField' => $modal_field,
        ]);
    }

    public function setOnSubmitRefreshRoute(): self
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_REFRESH_ROUTE,
        ]);
    }

    public function setOnSubmitRefreshWithKey(string $url, string $keyParams = 'id'): FormPage
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_REFRESH_WITH_KEY,
            'onSubmitGoTo' => $url,
            'onSubmitKeyParam' => [$keyParams],
        ]);
    }

    public function setOnSubmitRefreshWithKeyMultiple(string $url, array $keyParams): FormPage
    {
        return $this->setPageProps([
            'onSubmit' => self::ON_SUBMIT_REFRESH_WITH_KEY,
            'onSubmitGoTo' => $url,
            'onSubmitKeyParam' => $keyParams,
        ]);
    }

    public function validation(): void
    {
        if (!$this->formActionUrl) {
            throw new ResourceException('formActionUrl não definido');
        }

        if (!isset($this->pageProps['onSubmit'])) {
            throw new ResourceException('pageProps[onSubmit] não definido');
        }

        if ($this->pageProps['onSubmit'] === self::ON_SUBMIT_GO_TO && !$this->pageProps['onSubmitGoTo']) {
            throw new ResourceException(
                'pageProps[onSubmitGoTo] precisa ser definido ao utilizar onSubmit=ON_SUBMIT_GO_TO'
            );
        }

        if ($this->pageProps['onSubmit'] === self::ON_SUBMIT_REFRESH_WITH_KEY) {
            $url = $this->pageProps['onSubmitGoTo'];
            $keyParams = $this->pageProps['onSubmitKeyParam'];
            if (!$keyParams || !$url) {
                throw new ResourceException(
                    'É necessário executar o método setOnSubmitRefreshWithKey para o tipo ' . self::ON_SUBMIT_REFRESH_WITH_KEY
                );
            }

            $elements = count(explode('::', $url));
            if ($elements === 1) {
                throw new ResourceException('É necessário passar ao menos um parâmetro (::) na url');
            }

            if (($elements - 1) !== count($keyParams)) {
                $kp = implode(',', $keyParams);
                throw new ResourceException(
                    "A quantidade de parâmetros na url ($url) é diferente dos parâmetros enviados ($kp)" . count(
                        explode('::', $url)
                    ) . count($keyParams)
                );
            }
        }
    }

    public function buttonStoreCustomize($label = 'Salvar', $type = 'primary', $icon = null, $block = false): self
    {
        return $this->setPageProps([
            'button_store' => [
                'label' => $label,
                'type' => $type,
                'icon' => $icon,
                'block' => $block
            ]
        ]);
    }

}
