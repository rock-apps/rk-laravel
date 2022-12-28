<?php

namespace Rockapps\RkLaravel\ModelFilters;


use Rockapps\RkLaravel\Models\User;

class JobRunFilter extends BaseModelFilter
{
    public $relations = [];

    public function setup()
    {
        /** @var User $user */
        $user = \Auth::getUser();
    }

    ###### REPLACE-FILTERS-START ######
	public function description($value){return $this->whereLike('description', $value); }

	public function duration($value){ if(is_array($value)) { return $this->whereIn('duration', $value); } return $this->where('duration', $value); }
	public function durationMin($value){return $this->where('duration', '>=', $value); }
	public function durationMax($value){return $this->where('duration', '<=', $value); }

	public function error($value){return $this->whereLike('error', $value); }

	public function finishedAt($value){return $this->whereDate('finished_at', $value); }
	public function finishedAtStartAt($value){return $this->whereDate('finished_at', '>=', $value); }
	public function finishedAtEndAt($value){return $this->whereDate('finished_at', '<=', $value); }

	public function log($value){return $this->whereLike('log', $value); }

	public function logEcho($value){return $this->whereBool('log_echo', $value); }

	public function logFile($value){return $this->whereLike('log_file', $value); }

	public function logName($value){return $this->whereLike('log_name', $value); }

	public function name($value){return $this->whereLike('name', $value); }

	public function owner($value){ if(is_array($value)) { return $this->whereIn('owner_id', $value); } return $this->where('owner_id', $value); }
	public function ownerMin($value){return $this->where('owner_id', '>=', $value); }
	public function ownerMax($value){return $this->where('owner_id', '<=', $value); }

	public function ownerType($value){return $this->where('owner_type', $value); }

	public function progress($value){ if(is_array($value)) { return $this->whereIn('progress', $value); } return $this->where('progress', $value); }
	public function progressMin($value){return $this->where('progress', '>=', $value); }
	public function progressMax($value){return $this->where('progress', '<=', $value); }

	public function progressText($value){return $this->whereLike('progress_text', $value); }

	public function relate($value){ if(is_array($value)) { return $this->whereIn('related_id', $value); } return $this->where('related_id', $value); }
	public function relateMin($value){return $this->where('related_id', '>=', $value); }
	public function relateMax($value){return $this->where('related_id', '<=', $value); }

	public function relateType($value){return $this->where('related_type', $value); }

	public function startedAt($value){return $this->whereDate('started_at', $value); }
	public function startedAtStartAt($value){return $this->whereDate('started_at', '>=', $value); }
	public function startedAtEndAt($value){return $this->whereDate('started_at', '<=', $value); }

	public function status($value){return $this->whereLike('status', $value); }

	###### REPLACE-FILTERS-END ######

}
