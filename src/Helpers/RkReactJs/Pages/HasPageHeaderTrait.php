<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\WebComponent;

trait HasPageHeaderTrait
{
    public string $pageHeaderTitle = 'Página Sem Título';
    public string $pageHeaderSubtitle = '';
    /** @var array|WebComponent[] $pageHeaderChildren */
    public array $pageHeaderChildren = [];
    /** @var array|WebComponent[] $pageHeaderButtons */
    public array $pageHeaderButtons =[];
    public array $pageHeaderStyle = [
        'borderBottom' => '1px solid #cccccc'
    ];
    public bool $pageHeaderShowBackButton = true;

    public function setPageHeader($title, $subtitle = '', $showBackButton = true, $children = [], $pageStyle = ['borderBottom' => '1px solid #cccccc','padding'=>'0 24px'])
    {
        $this->pageHeaderTitle = $title;
        $this->pageHeaderSubtitle = $subtitle;
        $this->pageHeaderShowBackButton = $showBackButton;
        $this->pageHeaderChildren = $children;
        $this->pageHeaderStyle = $pageStyle;
        return $this;
    }

    public function setPageHeaderHide($value = true)
    {
        if($value) $this->pageHeaderStyle = ['display' => 'none'];
        return $this;
    }

    public function addButton(WebComponent $button): self
    {
        $this->pageHeaderButtons[] = $button;
        return $this;
    }

    public function getPageHeaderValues()
    {
        $buttons = [];
        foreach ($this->pageHeaderButtons as $button) {
            $buttons[] = $button->exportToReact();
        }
        $children = [];
        foreach ($this->pageHeaderChildren as $child) {
            $children[] = $child->exportToReact();
        }

        return [
            'title' => $this->pageHeaderTitle,
            'subtitle' => $this->pageHeaderSubtitle,
            'buttons' => $buttons,
            'onBack' => $this->pageHeaderShowBackButton === true,
            'style' => $this->pageHeaderStyle,
            'children' => $children,
        ];
    }
}
