<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\WebComponent;

trait PageHeaderTrait
{
    public string $pageTitle = 'Título da Página';
    public string $pageSubtitle = '';
    /** @var array|WebComponent[] $pageChildren */
    public array $pageChildren = [];
    /** @var array|WebComponent[] $pageButtons */
    public array $pageButtons;
    public array $pageStyle = [
        'borderBottom' => '1px solid #cccccc'
    ];
    public bool $pageShowBackButton = true;

    public function setPageHeader($title, $subtitle = '', $showBackButton = true, $children = [], $pageStyle = ['borderBottom' => '1px solid #cccccc'])
    {
        $this->pageTitle = $title;
        $this->pageSubtitle = $subtitle;
        $this->pageShowBackButton = $showBackButton;
        $this->pageChildren = $children;
        $this->pageStyle = $pageStyle;
        return $this;
    }
    
    public function setPageHeaderHide($value = true)
    {
        $this->pageStyle = ['display' => 'none'];
        return $this;
    }


    public function addButton(WebComponent $button): self
    {
        $this->pageButtons[] = $button;
        return $this;
    }


    public function getPageHeaderValues()
    {
        $buttons = [];
        foreach ($this->pageButtons as $button) {
            $buttons[] = $button->exportToReact();
        }
        $children = [];
        foreach ($this->pageChildren as $child) {
            $children[] = $child->exportToReact();
        }

        return [
            'title' => $this->pageTitle,
            'subtitle' => $this->pageSubtitle,
            'buttons' => $buttons,
            'onBack' => $this->pageShowBackButton === true,
            'style' => $this->pageStyle,
            'children' => $children,
        ];
    }
}