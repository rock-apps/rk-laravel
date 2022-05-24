<?php

namespace Rockapps\RkLaravel\ReactPages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class NotFoundPage
{
    public static function create(): PageInterface
    {
        return (new CustomPage())
            ->addComponents([
                Typography::createTitle('Página não encontrada')->setColsFullWidth(),
            ]);
    }

}
