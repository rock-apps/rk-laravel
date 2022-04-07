<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;

trait HasPagePropsTrait
{
    public Collection $pageProps;

    public function setPageProps(array $values = [])
    {
        if (!isset($this->pageProps)) {
            $this->pageProps = collect([]);
        }

        if ($values) $this->pageProps = $this->pageProps->merge($values);

        return $this;
    }

}
