<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Helpers\Convertions;
use Rockapps\RkLaravel\Models\JobRun;

class JobRunTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param JobRun $jobRun
     * @return array
     */
    public function transform(JobRun $job_run)
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
            'created_at' => (string)$job_run->created_at,
            'description' => $job_run->description,
            'duration' => $job_run->duration,
            'error' => $job_run->error,
            'finished_at' => (string)$job_run->finished_at,
            'id' => $job_run->id,
            'log' => $job_run->log,
            'log_echo' => $job_run->log_echo,
            'log_file' => $job_run->log_file,
            'log_name' => $job_run->log_name,
            'name' => $job_run->name,
            'owner_id' => $job_run->owner_id,
            'owner_type' => $job_run->owner_type,
            'progress' => $job_run->progress,
            'progress_text' => $job_run->progress_text,
            'related_id' => $job_run->related_id,
            'related_type' => $job_run->related_type,
            'started_at' => (string)$job_run->started_at,
            'status' => $job_run->status,
            'updated_at' => (string)$job_run->updated_at,
            'medias' => $this->transformMedias($job_run),
            ###### REPLACE-TRANSFORMER-END ######
            'log_table' => collect(explode("\n", $job_run->log))->map(function ($line) {
                return [
                    'date' => Convertions::getStringBetween($line, '[', ']'),
//                    'line' => $line,
                    'line' => str_replace("\t",'...',Convertions::getStringBetween($line, 'CUSTOM.INFO: ', '[] []')),
                ];
            })

        ];

        return $return;
    }
}
