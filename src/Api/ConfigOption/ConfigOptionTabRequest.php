<?php

namespace Rockapps\RkLaravel\Api\ConfigOption;


use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Tabs;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\TabPage;
use Rockapps\RkLaravel\Models\ConfigOption;

class ConfigOptionTabRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {

        $tabs = ConfigOption::whereType(Constants::CO_CONFIGURATIONS)->get()->map(function (ConfigOption $c) {
            return Tabs::createTabPane($c->name, ConfigOptionSaveRequest::class, '', $c->icon)
                ->setFixParams(['type' => Str::slug($c->name)]);
        })->toArray();


        return (new TabPage(RkReactRedux::CONFIG_OPTIONS))
            ->setPageHeader(PageHeader::create('Opções', 'Gestão de configurações e opções de acesso'))
            ->setTab(
                $tabs
//                [Tabs::createTabPane('Informações', ConfigOptionSaveRequest::class, '', Icons::PANEL_INFO),]
            );
    }

    public function rules()
    {
        return [

        ];
    }
}
