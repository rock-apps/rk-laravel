<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\JobRun;

class JobRunNotificationTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param JobRun $jobRun
     * @return array
     */
    public function transform(JobRun $jobRun)
    {
        $return = [

            'name' => (string)$jobRun->name,
            'status' => (string)$jobRun->status,
            'owner_type' => (int)$jobRun->owner_type,
            'owner_id' => (int)$jobRun->owner_id,
            'related_type' => (string)$jobRun->related_type,
            'related_id' => (int)$jobRun->related_id,
            'duration' => (int)$jobRun->duration,
//            'log' => (string)$jobRun->log,
            'progress' => (float)$jobRun->progress,
            'progress_text' => $jobRun->progress_text,
            'started_at' => (string)$jobRun->started_at,
            'finished_at' => (string)$jobRun->finished_at,
        ];

        return $return;
    }
}
