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
    public int $tabDefaultActiveKey = 0;
    public bool $tabCardShow = true;
    public string $tabCardTitle = '';
    public string $tabCardSubtitle = '';

    public function __construct(string $redux_model, int $tabDefaultActiveKey = 0)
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

    public function setTab(array $tabs = [], $orientation = 'vertical'): self
    {
        $this->tabOrientation = $orientation;
        foreach ($tabs as $tab) {
            $this->addTab($tab);
        }
        return $this;
    }

    public function addTab(WebComponentBase $tab): self
    {
        $this->tabPanes[] = $tab;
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
            'defaultActiveKey' => (string)$this->tabDefaultActiveKey,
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
