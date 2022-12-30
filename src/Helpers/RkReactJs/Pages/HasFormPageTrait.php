<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;

trait HasFormPageTrait
{
    use HasComponentsPageTrait;
    use HasReduxTrait;

    /** @var \Callable $renderLabel */
    public $renderLabel = null;
    public array $rules;
    public array $autofill = [];
    public ?string $formMethod = null;
    public string $formActionUrl = '';
    public array $morphValues = [];
    public array $fixParams = [];
    public array $formCardProps = [
        'show' => true,
        'title' => '',
        'subtitle' => '',
    ];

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

    public function getRulesValues(): array
    {
        return $this->rules;
    }

    public function setForm($action_url, array $autofill, string $redux_model, string $method = null): self
    {
        $this->setReduxProps($redux_model);
        $this->formActionUrl = $action_url;
        $this->autofill = $autofill;
        $this->formMethod = $method;
        if (!$redux_model) {
            throw new ResourceException('É necessário definir o ReduxModel');
        }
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

    public function setFormCard($show = true,array $props = []): self
    {
        $this->setFormCardProps(['show' => $show]);
        $this->setFormCardProps($props);

        return $this;
    }

    public function setFormCardProps(array $props = []): self
    {
        $this->formCardProps = array_merge($this->formCardProps, $props);

        return $this;
    }

    public function getRulesFieldValue($field): ?array
    {
        if (!array_key_exists($field, $this->rules)) {
            return [];
        }

        if (is_string($this->rules[$field])) {
            return explode('|', $this->rules[$field]);
        }
        return $this->rules[$field];
    }

    public function getFormValues(): array
    {
        return [
            'actionUrl' => $this->formActionUrl,
            'autofill' => $this->autofill,
            'fixParams' => $this->fixParams,
            'method' => $this->formMethod,
            'card' => $this->formCardProps,
        ];
    }

}
