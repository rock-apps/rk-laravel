<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\ModelFilters\MailTemplateFilter;
use Rockapps\RkLaravel\Transformers\MailTemplateTransformer;
use Spatie\MailTemplates\Exceptions\MissingMailTemplate;
use Spatie\MailTemplates\Interfaces\MailTemplateInterface;


/**
 * Rockapps\RkLaravel\Models\MailTemplate
 *
 * @property int $id
 * @property string $mailable
 * @property string|null $name
 * @property string|null $substitutions
 * @property string|null $subject
 * @property string $html_template
 * @property string|null $text_template
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $object
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate newQuery()
 * @method static \Illuminate\Database\Query\Builder|MailTemplate onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate query()
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereHtmlTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereMailable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereSubstitutions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereTextTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|MailTemplate withTrashed()
 * @method static \Illuminate\Database\Query\Builder|MailTemplate withoutTrashed()
 * @mixin \Eloquent
 * @property string|null $type
 * @method static \Illuminate\Database\Eloquent\Builder|MailTemplate whereType($value)
 * @property-read array $variables
 * @method static Builder|MailTemplate forMailable(\Illuminate\Contracts\Mail\Mailable $mailable)
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static Builder|MailTemplate whereDeletedAt($value)
 */
class MailTemplate extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, MailTemplateInterface
{
    use SoftDeletes, Auditable;

    public string $transformer = MailTemplateTransformer::class;

    protected $table = 'mail_templates';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'id' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'deleted_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'html_template',
		'mailable',
		'name',
		'subject',
		'substitutions',
		'text_template',
		'type',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'html_template' => 'required',
		'mailable' => 'required',
		'name' => 'nullable',
		'subject' => 'nullable',
		'substitutions' => 'nullable',
		'text_template' => 'nullable',
		'type' => 'nullable',
		###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
//        'active' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Template de E-mail.',
        'error.not_found' => 'Template de E-mail não encontrado.',
    ];


    public function modelFilter(): ?string
    {
        return $this->provideFilter(MailTemplateFilter::class);
    }


    public function scopeForMailable(Builder $query, Mailable $mailable): Builder
    {
        return $query->where('mailable', get_class($mailable));
    }

    public static function findForMailable(Mailable $mailable): self
    {
        $mailTemplate = static::forMailable($mailable)->first();

        if (! $mailTemplate) {
            throw MissingMailTemplate::forMailable($mailable);
        }

        return $mailTemplate;
    }

    public function getHtmlLayout(): ?string
    {
        return null;
    }

    public function getTextLayout(): ?string
    {
        return null;
    }

    public function getVariables(): array
    {
        $mailableClass = $this->mailable;

        if (! class_exists($mailableClass)) {
            return [];
        }

        return $mailableClass::getVariables();
    }

    public function getVariablesAttribute(): array
    {
        return $this->getVariables();
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getHtmlTemplate(): string
    {
        return $this->html_template;
    }

    public function getTextTemplate(): ?string
    {
        return $this->text_template;
    }
}
