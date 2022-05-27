<?php

namespace Rockapps\RkLaravel\ReactPages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class NotFoundPage
{
    public static function create(string $title = 'Página não encontrada', string $subtitle = '', array $components = []): PageInterface
    {
        return (new CustomPage())
            ->addComponents([
                Typography::createTitle($title)->setColsFullWidth(),
                Typography::createParagraph($subtitle)->setColsFullWidth(),
            ])
            ->addComponents($components);
    }

}
