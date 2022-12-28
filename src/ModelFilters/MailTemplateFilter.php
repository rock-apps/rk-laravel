<?php

namespace Rockapps\RkLaravel\ModelFilters;

class MailTemplateFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }

    ###### REPLACE-FILTERS-START ######
	public function htmlTemplate($value){return $this->whereLike('html_template', $value); }

	public function mailable($value){return $this->whereLike('mailable', $value); }

	public function name($value){return $this->whereLike('name', $value); }

	public function subject($value){return $this->whereLike('subject', $value); }

	public function substitutions($value){return $this->whereLike('substitutions', $value); }

	public function textTemplate($value){return $this->whereLike('text_template', $value); }

	public function type($value){return $this->whereLike('type', $value); }

	###### REPLACE-FILTERS-END ######
}

