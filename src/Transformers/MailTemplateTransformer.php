<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\MailTemplate;

class MailTemplateTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param MailTemplate $mail_template
     * @return array
     */
    public function transform(MailTemplate $mail_template): array
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
		'created_at' => (string) $mail_template->created_at,
		'deleted_at' => (string) $mail_template->deleted_at,
		'html_template' => $mail_template->html_template,
		'id' => $mail_template->id,
		'mailable' => $mail_template->mailable,
		'name' => $mail_template->name,
		'subject' => $mail_template->subject,
		'substitutions' => $mail_template->substitutions,
		'text_template' => $mail_template->text_template,
		'type' => $mail_template->type,
		'updated_at' => (string) $mail_template->updated_at,
		'medias' => $this->transformMedias($mail_template),
		###### REPLACE-TRANSFORMER-END ######
        ];

        return $return;
    }
}

