<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMePlan;
use Rockapps\RkLaravel\ModelFilters\PlanFilter;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Transformers\PlanTransformer;

/**
 * Rockapps\RkLaravel\Models\Plan
 *
 * @property-read Address $address
 * @property-read Collection|Address[] $addresses
 * @property-read int|null $addresses_count
 * @property-read Collection|UserDevice[] $devices
 * @property-read int|null $devices_count
 * @property-write mixed $birth_date
 * @property-write mixed $document
 * @property-write mixed $gender
 * @property-write mixed $mobile
 * @property-write mixed $photo
 * @property-write mixed $telephone
 * @method static Builder|User newModelQuery()
 * @method static Builder|User newQuery()
 * @method static Builder|User query()
 * @mixin Eloquent
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $headline
 * @property string|null $remember_token
 * @property string $suspended
 * @property string $verified
 * @property string|null $verification_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $pgm_customer_id
 * @property int $can_pay_with_boleto
 * @property int $can_pay_with_bank
 * @property int $can_pay_with_cash
 * @property int $can_pay_with_cc
 * @method static Builder|User whereBirthDate($value)
 * @method static Builder|User whereCanPayWithBank($value)
 * @method static Builder|User whereCanPayWithBoleto($value)
 * @method static Builder|User whereCanPayWithCash($value)
 * @method static Builder|User whereCanPayWithCc($value)
 * @method static Builder|User whereCreatedAt($value)
 * @method static Builder|User whereDocument($value)
 * @method static Builder|User whereEmail($value)
 * @method static Builder|User whereGender($value)
 * @method static Builder|User whereId($value)
 * @method static Builder|User whereMobile($value)
 * @method static Builder|User whereName($value)
 * @method static Builder|User wherePassword($value)
 * @method static Builder|User wherePgmCustomerId($value)
 * @method static Builder|User wherePhoto($value)
 * @method static Builder|User whereRememberToken($value)
 * @method static Builder|User whereSuspended($value)
 * @method static Builder|User whereTelephone($value)
 * @method static Builder|User whereUpdatedAt($value)
 * @method static Builder|User whereVerificationToken($value)
 * @method static Builder|User whereVerified($value)
 * @property float $value
 * @property string $gateway
 * @property int $days
 * @property int $trial_days
 * @property string|null $payment_method
 * @property string $color
 * @property string|null $charges
 * @property string $installments
 * @property string|null $pgm_plan_id
 * @property int $active
 * @property int $invoice_reminder
 * @property string|null $comments_operator
 * @property string|null $deleted_at
 * @property-read Collection|Subscription[] $subscriptions
 * @property-read int|null $subscriptions_count
 * @method static Builder|Plan whereAtive($value)
 * @method static Builder|Plan whereCharges($value)
 * @method static Builder|Plan whereColor($value)
 * @method static Builder|Plan whereCommentsOperator($value)
 * @method static Builder|Plan whereDays($value)
 * @method static Builder|Plan whereDeletedAt($value)
 * @method static Builder|Plan whereGateway($value)
 * @method static Builder|Plan whereInstallments($value)
 * @method static Builder|Plan whereInvoiceReminder($value)
 * @method static Builder|Plan wherePaymentMethod($value)
 * @method static Builder|Plan wherePgmPlanId($value)
 * @method static Builder|Plan whereTrialDays($value)
 * @method static Builder|Plan whereValue($value)
 * @method static Builder|Plan whereActive($value)
 * @property string $code
 * @method static Builder|Plan whereCode($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan filter($input = [], $filter = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan whereLike($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan whereHeadline($value)
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Plan onlyTrashed()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Plan withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Plan withoutTrashed()
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property string|null $apple_product_id
 * @property string|null $google_product_id
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan whereAppleProductId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Plan whereGoogleProductId($value)
 * @property bool $active_ios
 * @property bool $active_android
 * @property string|null $description
 * @property-read Collection|\Rockapps\RkLaravel\Models\Variant[] $variants
 * @property-read int|null $variants_count
 * @method static Builder|Plan whereActiveAndroid($value)
 * @method static Builder|Plan whereActiveIos($value)
 * @method static Builder|Plan whereDescription($value)
 * @property int|null $product_id
 * @property-read \Rockapps\RkLaravel\Models\Product|null $product
 * @method static Builder|Plan whereProductId($value)
 */
class Plan extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable;

    public const GATEWAY_MANUAL = 'MANUAL';
    public const GATEWAY_PAGARME = 'PAGARME';
    public const GATEWAY_IAP = 'IAP';
    public string $transformer = PlanTransformer::class;
    protected $guarded = [];

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'active' => 'bool',
		'active_android' => 'bool',
		'active_ios' => 'bool',
		'days' => 'int',
		'id' => 'int',
		'invoice_reminder' => 'int',
		'product_id' => 'int',
		'trial_days' => 'int',
		'value' => 'decimal:2',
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
		'active',
		'active_android',
		'active_ios',
		'apple_product_id',
		'charges',
		'code',
		'color',
		'comments_operator',
		'days',
		'description',
		'gateway',
		'google_product_id',
		'headline',
		'installments',
		'invoice_reminder',
		'name',
		'payment_method',
		'pgm_plan_id',
		'product_id',
		'trial_days',
		'value',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'active' => 'required|bool',
		'active_android' => 'required|bool',
		'active_ios' => 'required|bool',
		'apple_product_id' => 'nullable|max:191',
		'charges' => 'nullable|max:191',
		'code' => 'required|max:191',
		'color' => 'required|max:191',
		'comments_operator' => 'nullable|max:191',
		'days' => 'required|numeric',
		'description' => 'nullable',
		'gateway' => 'required|max:191',
		'google_product_id' => 'nullable|max:191',
		'headline' => 'nullable|max:191',
		'installments' => 'required|max:191',
		'invoice_reminder' => 'required|numeric',
		'name' => 'required|max:191',
		'payment_method' => 'nullable|max:191',
		'pgm_plan_id' => 'nullable|max:191',
		'product_id' => 'nullable|numeric',
		'trial_days' => 'required|numeric',
		'value' => 'required|numeric',
		###### REPLACE-RULES-END ######
        'value' => 'required|numeric',
        'name' => 'required|string',
        'gateway' => 'required|string|in:MANUAL,PAGARME,IAP',
        'days' => 'required|numeric',
        'trial_days' => 'required|numeric',
        'payment_method' => 'nullable|string',
        'color' => 'nullable|string',
        'charges' => 'nullable|numeric',
        'installments' => 'required|numeric',
//        'pgm_plan_id',
        'active' => 'required|boolean',
        'invoice_reminder' => 'required|numeric',
        'comments_operator' => 'nullable|string',
        'apple_product_id' => 'nullable|string',
        'google_product_id' => 'nullable|string',
        'product_id' => 'nullable|numeric|exists:products,id',
    ];

    protected $attributes = [
        'gateway' => self::GATEWAY_MANUAL,
        'days' => 30,
        'trial_days' => 0,
        'payment_method' => 'boleto,credit_card,iap',
        'color' => '#000000',
        'charges' => null,
        'installments' => 1,
        'active' => true,
        'active_android' => false,
        'active_ios' => false,
        'invoice_reminder' => 4,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o plano.',
        'error.not_found' => 'Plano não encontrado.',
    ];

    public static function boot():void
    {
        parent::boot();
        self::saved(function (Plan $plan) {
            if ($plan->gateway === self::GATEWAY_PAGARME) {
                return PagarMePlan::save($plan);
            }
            return true;
        });
        self::updating(function (Plan $plan) {

            if ($plan->gateway === self::GATEWAY_PAGARME && $plan->pgm_plan_id) {
                $immutable_values = [
                    'gateway',
                    'days',
                    'payment_method',
                    'charges',
                    'installments',
                ];

                foreach ($immutable_values as $immutable_value) {
                    $plan->$immutable_value = $plan->getOriginal($immutable_value);
                }
            }
        });
    }

    public function validate(array $rules = array()):bool
    {
        if ($this->active_android) $rules['google_product_id'] = ['required', 'string', 'min:3'];
        if ($this->active_ios) $rules['apple_product_id'] = ['required', 'string', 'min:3'];

        return parent::validate($rules);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function product()
    {
        return $this->hasOne(Product::class, 'id', 'product_id')->withTrashed();
    }

    public function variants(): BelongsToMany
    {
        return $this->belongsToMany(Variant::class, 'object_variants', 'object_id', 'variant_id')
            ->wherePivot('object_type', '=', Plan::class);
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(PlanFilter::class);
    }
}
