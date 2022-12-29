<?php

namespace Rockapps\RkLaravel\Api\JobRun;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-START ######
 * @queryParam description string
 * @queryParam duration numeric
 * @queryParam error string
 * @queryParam finished_at date
 * @queryParam id numeric
 * @queryParam log string
 * @queryParam log_echo bool
 * @queryParam log_file string
 * @queryParam log_name string
 * @queryParam name string
 * @queryParam owner_id numeric
 * @queryParam owner_type string
 * @queryParam progress numeric
 * @queryParam progress_text string
 * @queryParam related_id numeric
 * @queryParam related_type string
 * @queryParam started_at date
 * @queryParam status string
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-END ######
 */
class JobRunIndexRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de JobRun"))
            ->setFormCard(true)
            ->setForm("/job-runs", [], RkReactRedux::JOB_RUN)
            ->addComponents([
                Number::createInputId("id"),
                Date::createDateTimeRange('started_at','Iniciado Em'),
            ])->addTable(
                (new Table())
                    ->addColumnLink("Cód.", "id", RkReactRoutes::JOB_RUN.'/panel', "id")
                    ->addColumnString('Name', 'name')
                    ->addColumnString('Status', 'status')
                    ->addColumnNumber('Duração', 'duration', 0, null, 's')
                    ->addColumnString('Log', 'log')
                    ->addColumnNumber('Progress', 'progress', '', '', '%')
//                    ->addColumnString('progress_text','progress_text')
//                    ->addColumnString('owner_id','owner_id')
//                    ->addColumnString('owner_type','owner_type')
//                    ->addColumnString('related_id','related_id')
//                    ->addColumnString('related_type','related_type')
                    ->addColumnDate('started_at', 'started_at')
                    ->addColumnDate('finished_at', 'finished_at')
//                    ->addColumnDate('updated_at','updated_at')
            );
    }

    public function rules()
    {
        return [
            ###### REPLACE-INDEX-REQUEST-RULES-START ######
		'description' => 'nullable',
		'duration' => 'nullable|numeric',
		'error' => 'nullable',
		'finished_at' => 'nullable|date',
		'log' => 'nullable',
		'log_echo' => 'nullable|bool',
		'log_file' => 'nullable|max:1000',
		'log_name' => 'nullable|max:191',
		'name' => 'nullable|max:191',
		'owner_id' => 'nullable|numeric',
		'owner_type' => 'nullable|max:191',
		'progress' => 'nullable|numeric',
		'progress_text' => 'nullable',
		'related_id' => 'nullable|numeric',
		'related_type' => 'nullable|max:191',
		'started_at' => 'nullable|date',
		'status' => 'nullable|max:191',
		'medias_upload' => 'nullable|array',
		###### REPLACE-INDEX-REQUEST-RULES-END ######
        ];
    }
}
