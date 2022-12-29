<?php

namespace Rockapps\RkLaravel\Api\JobRun;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsTrend;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi\MetricsSeries;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Card;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Description;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\DescriptionItem;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Row;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Statistic;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class JobRunViewRequest extends \Rockapps\RkLaravel\Api\RequestBase
{
    public function getPage(): PageInterface
    {

        return (new CustomPage($this->rules()))
            ->setPageProps(['url' => '/job-runs/'.PageBase::getParams('id')])
            ->setReduxProps(RkReactRedux::JOB_RUN.'_PANEL')
            ->addComponents([
                Description::create([
                    DescriptionItem::create('error','error'),
                    DescriptionItem::create('id','id'),
                    DescriptionItem::create('status','status'),
                    DescriptionItem::create('duration','duration'),
                    DescriptionItem::create('description','description'),
                    DescriptionItem::create('log_file','log_file'),
                    DescriptionItem::create('log_name','log_name'),
                    DescriptionItem::create('name','name'),
                    DescriptionItem::create('owner_id','owner_id'),
                    DescriptionItem::create('owner_type','owner_type'),
                    DescriptionItem::create('related_id','related_id'),
                    DescriptionItem::create('related_type','related_type'),
                    DescriptionItem::create('progress','progress'),
                    DescriptionItem::create('progress_text','progress_text'),
                    DescriptionItem::create('started_at','started_at'),
                    DescriptionItem::create('finished_at','finished_at'),
                    DescriptionItem::create('created_at','created_at'),
                ]),
                Card::create([

                    (new Table([
                        'pagination' => false,
                        'showHeader' => true,
                        'bordered' => false,
                        'sorter' => false,
                        'size' => 'small',
                        'showSorterTooltip'=>false
                    ], 'log_table'
                    ))
                        ->setColsFullWidth()
                        ->addColumnDate('Date', 'date','DD/MM/YY HH:mm:ss',200)
                        ->addColumnString('Log', 'line')
                ],
                    'Log Run',
                    ['bodyStyle' => ['padding' => 0, 'paddingTop' => '2px'], 'size' => 'small'])
                    ->setColsFullWidth(),
            ]);
    }
}
