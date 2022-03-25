<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

interface ComponentInterface
{
    public function exportToReact(PageInterface $formData): array;
}
