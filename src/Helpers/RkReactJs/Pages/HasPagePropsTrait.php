<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

trait HasPagePropsTrait
{
    public Collection $pageProps;

    public function setPageProps(array $value = [])
    {
        if ($value) $this->pageProps = collect($value);
        return $this;
    }

}
