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
		'id' => $mail_template->id,
		'mailable' => $mail_template->mailable,
		'name' => $mail_template->name,
		'type' => $mail_template->type,
		'substitutions' => $mail_template->substitutions,
		'subject' => $mail_template->subject,
		'html_template' => $mail_template->html_template,
		'text_template' => $mail_template->text_template,
		'created_at' => (string) $mail_template->created_at,
		'updated_at' => (string) $mail_template->updated_at,
		'medias' => $this->transformMedias($mail_template),
		###### REPLACE-TRANSFORMER-END ######
        ];

        return $return;
    }
}

