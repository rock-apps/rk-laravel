<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

trait HasPageHeaderTrait
{
    public string $pageHeaderTitle = '';
    public string $pageHeaderSubtitle = '';
    /** @var array|WebComponentBase[] $pageHeaderChildren */
    public array $pageHeaderChildren = [];
    /** @var array|WebComponentBase[] $pageHeaderButtons */
    public array $pageHeaderButtons = [];
    public array $pageHeaderStyle = [
        'borderBottom' => '1px solid #cccccc'
    ];
    public bool $pageHeaderShowBackButton = true;
    public array $pageHeaderProps = [];

    public function setPageHeader($title = '', $subtitle = '', $showBackButton = true, $children = [], $pageStyle = ['borderBottom' => '1px solid #cccccc', 'padding' => '0 24px'])
    {
        $this->pageHeaderTitle = $title;
        $this->pageHeaderSubtitle = $subtitle;
        $this->pageHeaderShowBackButton = $showBackButton;
        $this->pageHeaderChildren = $children;
        $this->pageHeaderStyle = $pageStyle;
        $this->setPageHeaderHide(!$title);
        return $this;
    }

    public function setPageHeaderHide($value = true)
    {
        if ($value) $this->pageHeaderStyle = ['display' => 'none'];
        return $this;
    }

    public function addButton(WebComponentBase $button): self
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
            'props' => [
                'title' => $this->pageHeaderTitle,
                'subTitle' => $this->pageHeaderSubtitle,
                'onBack' => $this->pageHeaderShowBackButton === true,
                'style' => $this->pageHeaderStyle,
            ],
            'buttons' => $buttons,
            'children' => $children,
        ];
    }
}
