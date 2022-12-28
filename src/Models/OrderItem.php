<?php

namespace Rockapps\RkLaravel\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;

/**
 * Rockapps\RkLaravel\Models\Item
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Order $order
 * @property-read Product $product
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem newQuery()
 * @method static \Illuminate\Database\Query\Builder|OrderItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ModelBase whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|OrderItem withTrashed()
 * @method static \Illuminate\Database\Query\Builder|OrderItem withoutTrashed()
 * @mixin \Eloquent
 * @property int $id
 * @property string|null $comments
 * @property int $quantity
 * @property float $unit_value
 * @property float $total_value
 * @property int|null $product_id
 * @property int|null $order_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereTotalValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereUnitValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrderItem whereUpdatedAt($value)
 */
class OrderItem extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable;

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'id' => 'int',
		'order_id' => 'int',
		'product_id' => 'int',
		'quantity' => 'int',
		'total_value' => 'decimal:2',
		'unit_value' => 'decimal:2',
		###### REPLACE-CASTS-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'comments',
		'order_id',
		'product_id',
		'quantity',
		'total_value',
		'unit_value',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'deleted_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'comments' => 'nullable|max:191',
		'order_id' => 'nullable|numeric',
		'product_id' => 'nullable|numeric',
		'quantity' => 'nullable|numeric',
		'total_value' => 'nullable|numeric',
		'unit_value' => 'nullable|numeric',
		###### REPLACE-RULES-END ######
        'quantity' => 'required|numeric',
        'product_id' => 'required|numeric|exists:products,id',
        'order_id' => 'required|numeric|exists:orders,id',
    ];
    protected $attributes = [
        'quantity' => 0,
        'unit_value' => 0,
        'total_value' => 0
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Item.',
        'error.not_found' => 'Item não encontrado.',
    ];

    public static function boot()
    {
        parent::boot();
        self::saved(function (OrderItem $item) {
            $order = $item->order;
            $order->total_value = $order->getTotalValue();
            $order->save();
        });
        self::deleted(function (OrderItem $item) {
            $order = $item->order;
            $order->total_value = $order->getTotalValue();
            $order->save();
        });

    }

    public function validate(array $rules = array()):bool
    {
        $product = Product::withTrashed()->findOrFail($this->product_id);
        $this->unit_value = $product->unit_value;
        $this->total_value = $this->quantity * $this->unit_value;

        $order = Order::findOrFail($this->order_id);

        if ($product->company_id !== $order->company_id) {
            throw new ResourceException('Este produto não pertence a essa empresa.');
        }

        if ($order->status !== Order::STATUS_DRAFT) {
            throw new ResourceException('Não é possível adicionar itens a este pedido.');
        }

        if (!$this->id && (!$product->active || $product->deleted_at)) {
            throw new ResourceException("O produto $product->name não está mais disponível.");

        }

        return parent::validate($rules);
    }

    public function order()
    {
        $class = config('rk-laravel.order.model', Order::class);
        return $this->belongsTo($class, 'order_id', 'id');
    }

    public function product()
    {
        $class = config('rk-laravel.product.model', Product::class);
        return $this->belongsTo($class, 'product_id', 'id')->withTrashed();
    }

    public function delete()
    {
        if ($this->order->status !== Order::STATUS_DRAFT) {
            throw new ResourceException('Não é mais possível excluir um item deste pedido');
        }
        return parent::delete();
    }
}
