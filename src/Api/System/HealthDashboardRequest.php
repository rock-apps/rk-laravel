<?php

namespace Rockapps\RkLaravel\Api\System;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Card;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Loop;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class HealthDashboardRequest extends \Rockapps\RkLaravel\Api\RequestBase
{

    public function getPage(): PageInterface
    {
        return (new CustomPage($this->rules()))
            ->setPageProps(['url' => '/system/health-dashboard'])
            ->addComponents([
                Loop::create([


                    Card::create([
                        Typography::createText('', 'name')->setColsFullWidth()
                        ->setComponentStyle(['fontWeight'=>'700']),
//                        Typography::createText('', 'errorMessage'),
                        Loop::create([
                            Typography::createText('', 'result.healthy')->setColsFullWidth(),
                            Typography::createText('', 'result.status')->setColsFullWidth(),
                            Typography::createText('', 'result.errorMessage')->setColsFullWidth(),
                        ], 'targets')
                            ->setColsFullWidth()
                    ])
                        ->setColsSmall(8)


                ], 'items')
                    ->setColsFullWidth(),


            ]);
    }

}
