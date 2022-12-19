<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

class TabPage extends PageBase implements PageInterface
{
    use HasPageHeaderTrait;
    use HasReduxTrait;

    public array $tabPanes = [];
    public string $tabOrientation = 'vertical';
    public string $tabDefaultActiveKey = '';
    public bool $tabCardShow = true;
    public string $tabCardTitle = '';
    public string $tabCardSubtitle = '';
    public bool $tabDestroyInactiveTabPane = false;
    public string $prefixTabField = '';

    public function __construct(string $redux_model, string $tabDefaultActiveKey = '')
    {
        $this->main_component = PageBase::MAIN_COMP_TAB;
        $this->tabDefaultActiveKey = $tabDefaultActiveKey;
        $this->setReduxProps($redux_model);
    }

    public function setTabCard($cardShow = true, $cardTitle = '', $cardSubtitle = ''): self
    {
        $this->tabCardShow = $cardShow;
        $this->tabCardTitle = $cardTitle;
        $this->tabCardSubtitle = $cardSubtitle;
        return $this;
    }

    public function setDestroyInactiveTabPane($value = false): self
    {
        $this->tabDestroyInactiveTabPane = $value;
        return $this;
    }

    public function setTab(array $tabs = [], $orientation = 'vertical'): self
    {
        $this->tabOrientation = $orientation;
        foreach ($tabs as $key => $tab) {
            $this->addTab($tab);
        }
        return $this;
    }

    public function addTab(?WebComponentBase $tab = null): self
    {
        if($tab) {
            $this->tabPanes[] = $tab;
        }
        return $this;
    }

    public function getTabsValues(): array
    {
        $tabs = [];
        foreach ($this->tabPanes as $tab) {
            $tabs[] = $tab->exportToReact();
        }

        return [
            'orientation' => $this->tabOrientation,
            'destroyInactiveTabPane' => $this->tabDestroyInactiveTabPane,
            'defaultActiveKey' => $this->tabDefaultActiveKey ?: $this->tabPanes[0]->field,
            'tabPanes' => $tabs,
            'card' => [
                'show' => $this->tabCardShow,
                'title' => $this->tabCardTitle,
                'subtitle' => $this->tabCardSubtitle,
            ]
        ];
    }

    public function validation(): void
    {
        if (!$this->tabPanes) {
            throw new ResourceException('tabPanes não definido');
        }
    }

}
