<?php

namespace Rockapps\RkLaravel\Api\Develop;


use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;


class ArtisanRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new CustomPage($this->rules()))
            ->setPageHeader(PageHeader::create('Artisan'))
//            ->setForm('/')
            ->addComponents([
//                Button::createButtonAction('/artisan/run', 'GET', 'Seed GET',['command' => 'inspire'], RkReactRedux::ARTISAN),
                Button::createButtonAction('/artisan/run', 'POST', 'migrate:fresh --seed --force',['command' => 'migrate:fresh --seed --force'], RkReactRedux::ARTISAN),
                Button::createButtonAction('/artisan/run', 'POST', 'cache:clear',['command' => 'cache:clear'], RkReactRedux::ARTISAN),
                Button::createButtonAction('/artisan/run', 'POST', 'config:clear',['command' => 'config:clear'], RkReactRedux::ARTISAN),
                Button::createButtonAction('/artisan/run', 'POST', 'config:cache',['command' => 'config:cache'], RkReactRedux::ARTISAN),
                Button::createButtonAction('/artisan/run', 'POST', 'route:clear',['command' => 'route:clear'], RkReactRedux::ARTISAN),
                Button::createButtonAction('/artisan/run', 'POST', 'route:cache',['command' => 'route:cache'], RkReactRedux::ARTISAN),
//                Button::createButtonAction('/artisan/go', 'POST', 'Seed POST',['param' => 'a'], RkReactRedux::ARTISAN),
//                Button::createButtonAction('/artisan/go', 'PUT', 'Seed PUT',['param' => 'a'], RkReactRedux::ARTISAN),
//                Button::createButtonAction('/artisan/go', 'DELETE', 'Seed DELETE',['param' => 'a'], RkReactRedux::ARTISAN),

                Table::create(Table::DEFAULT_PROPS)
                    ->setReduxModel(RkReactRedux::ARTISAN)
                    ->addColumnNumber('id','id')
                    ->addColumnString('message','message')
            ]);
    }

}
