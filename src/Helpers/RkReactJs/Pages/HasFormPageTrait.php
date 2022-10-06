<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;

trait HasFormPageTrait
{
    use HasComponentsPageTrait;
    use HasReduxTrait;

    /** @var \Callable $renderLabel */
    public $renderLabel = null;
    public array $rules;
    public array $autofill = [];
    public bool $formCardShow = true;
    public ?string $formMethod = null;
    public string $formCardTitle = '';
    public string $formCardSubtitle = '';
    public string $formActionUrl = '';
    public array $morphValues = [];
    public array $fixParams = [];

    /**
     * Esse função sobrescreve todas as label
     *
     * @param callable $function
     * @return $this
     */
    public function setRenderLabel(callable $function): self
    {
        $this->renderLabel = $function;
        return $this;
    }


    public function getRulesValues()
    {
        return $this->rules;
    }

    public function setForm($action_url, array $autofill, string $redux_model,string $method = null): self
    {
        $this->setReduxProps($redux_model);
        $this->formActionUrl = $action_url;
        $this->autofill = $autofill;
        $this->formMethod = $method;
        if(!$redux_model) throw new ResourceException('É necessário definir o ReduxModel');
        return $this;
    }

    /**
     *
     *
     * ['field' => 'relate_type', 'value' => '_class'], // Vai rodar um fixParams dos dados do transformer antes de enviar para a API
     * ['field' => 'relate_id', 'value' => 'id'],
     * ['field' => 'related_type', 'value' => '_class'], // Vai rodar um fixParams dos dados do transformer antes de enviar para a API
     * ['field' => 'related_id', 'value' => 'id'],
     *
     *
     * @param array $morph
     * @return $this
     */
    public function setMorph(array $morph)
    {
        foreach ($morph as $item) {
            if (!isset($item['field']) || !isset($item['value'])) {
                throw new ResourceException('O array de morph precisa conter os campos field e value');
            }
        }
        $this->morphValues = $morph;
        return $this;
    }

    public function setFixParams($value = []): self
    {
        $this->fixParams = $value;
        return $this;
    }

    public function setFormCard($cardShow = true, $cardTitle = '', $cardSubtitle = ''): self
    {
        $this->formCardShow = $cardShow;
        $this->formCardTitle = $cardTitle;
        $this->formCardSubtitle = $cardSubtitle;
        return $this;
    }

    public function getRulesFieldValue($field): ?array
    {
        if (!array_key_exists($field, $this->rules)) return [];

        if (is_string($this->rules[$field])) return explode('|', $this->rules[$field]);
        return $this->rules[$field];
    }

    public function getFormValues()
    {
        return [
            'actionUrl' => $this->formActionUrl,
            'autofill' => $this->autofill,
            'fixParams' => $this->fixParams,
            'method' => $this->formMethod,
            'card' => [
                'show' => $this->formCardShow,
                'title' => $this->formCardTitle,
                'subtitle' => $this->formCardSubtitle,
            ]
        ];
    }

}
