<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\ModelFilters\ProductVariantFilter;
use Rockapps\RkLaravel\Transformers\ProductVariantTransformer;


/**
 * Rockapps\RkLaravel\Models\ProductVariant
 *
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Model|Eloquent $object
 * @method static Builder|ProductVariant filter($input = [], $filter = null)
 * @method static Builder|ProductVariant newModelQuery()
 * @method static Builder|ProductVariant newQuery()
 * @method static \Illuminate\Database\Query\Builder|ProductVariant onlyTrashed()
 * @method static Builder|ProductVariant paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|ProductVariant query()
 * @method static Builder|ProductVariant simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|ProductVariant whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|ProductVariant whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|ProductVariant whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|ProductVariant withTrashed()
 * @method static \Illuminate\Database\Query\Builder|ProductVariant withoutTrashed()
 * @mixin Eloquent
 * @property int $id
 * @property int $product_id
 * @property int $variant_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|ProductVariant whereCreatedAt($value)
 * @method static Builder|ProductVariant whereDeletedAt($value)
 * @method static Builder|ProductVariant whereId($value)
 * @method static Builder|ProductVariant whereProductId($value)
 * @method static Builder|ProductVariant whereUpdatedAt($value)
 * @method static Builder|ProductVariant whereVariantId($value)
 * @property-read \Rockapps\RkLaravel\Models\Product|null $product
 * @property-read \Rockapps\RkLaravel\Models\Variant|null $variant
 */
class ProductVariant extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable;

    public string $transformer = ProductVariantTransformer::class;

    protected $table = 'product_variants';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
        'id' => 'int',
        'product_id' => 'int',
        'variant_id' => 'int',
        ###### REPLACE-CASTS-END ######
        'object_id' => 'decimal:2',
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
        'product_id',
        'variant_id',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
        'product_id' => 'required|numeric',
        'variant_id' => 'required|numeric',
        ###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
//        'active' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Produto-Variante.',
        'error.not_found' => 'Produto-Variante não encontrado.',
    ];

    public function validate(array $rules = array()): bool
    {
        $p_model = config('rk-laravel.product.model',Product::class);
        $p = $p_model::findOrFail($this->product_id);

        $v = Variant::findOrFail($this->variant_id);

        $v_ids = $v->categories()->get()->pluck('id')->toArray();
        $p_ids = $p->categories()->get()->pluck('id')->toArray();


        if($v_ids === array_diff($v_ids,$p_ids)) {
            throw new ResourceException('Esta variante não possui nenhuma categoria deste produto.');
        }


        return parent::validate($rules);
    }

    public function variant(): HasOne
    {
        return $this->hasOne(\Rockapps\RkLaravel\Models\Variant::class, 'id', 'variant_id');
    }

    public function product(): HasOne
    {
        $class = config('rk-laravel.product.model', Product::class);
        return $this->hasOne($class, 'id', 'product_id');
    }


    public function modelFilter(): ?string
    {
        return $this->provideFilter(ProductVariantFilter::class);
    }
}
