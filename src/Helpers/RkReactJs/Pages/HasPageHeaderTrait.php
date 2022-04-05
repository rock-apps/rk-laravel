<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

trait HasPageHeaderTrait
{
    public PageHeader $pageHeader;

    public function setPageHeader(PageHeader $pageHeader)
    {
        $this->pageHeader = $pageHeader;
        return $this;
    }

}
