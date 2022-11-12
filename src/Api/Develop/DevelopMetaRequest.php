<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Rockapps\RkLaravel\Api\Address\AddressIndexRequest;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Alert;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Card;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Description;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\DescriptionItem;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Divider;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Icon;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Result;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Tabs;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class DevelopMetaRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new CustomPage($this->rules()))
            ->setPageProps(['url' => '/develop/meta'])
            ->addComponents([
                Typography::createTitle('Meta'),
                Typography::createParagraph('Visualize o modal.'),
                Typography::createParagraph('Visualize o toast'),
                Typography::createParagraph('Visualize o alert.'),
            ]);
    }

}
