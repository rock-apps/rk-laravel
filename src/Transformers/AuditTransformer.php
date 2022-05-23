<?php

namespace Rockapps\RkLaravel\Transformers;


use OwenIt\Auditing\Models\Audit;

class AuditTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Audit $audit
     * @return array
     */
    public function transform(Audit $audit)
    {
        return [
            'id' => $audit->id,
            'user_type' => $audit->user_type,
            'user_id' => $audit->user_id,
            'user' => $audit->user  ?$audit->user->transform(UserSingleTransformer::class):null,
            'event' => $audit->event,
            'auditable_type' => $audit->auditable_type,
            'auditable_id' => $audit->auditable_id,
            'old_values' => $audit->old_values,
            'old_values_html' => implode('<br/>', collect($audit->old_values)->map(function ($value, $field) {
                return "$field => " . $value;
            })->toArray()),
            'new_values' => $audit->new_values,
            'new_values_html' => implode('<br/>', collect($audit->new_values)->map(function ($value, $field) {
                return "$field => " . $value;
            })->toArray()),
            'url' => $audit->url,
            'ip_address' => $audit->ip_address,
            'user_agent' => $audit->user_agent,
            'tags' => $audit->tags,
            'created_at' => (string)$audit->created_at,
            'updated_at' => (string)$audit->updated_at,
        ];
    }
}
