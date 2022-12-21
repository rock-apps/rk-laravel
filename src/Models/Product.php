<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Image;
use Rockapps\RkLaravel\ModelFilters\ProductFilter;
use Rockapps\RkLaravel\Traits\HasCategories;
use Rockapps\RkLaravel\Traits\Rate\Rateable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Spatie\MediaLibrary\Models\Media;

/**
 * Rockapps\RkLaravel\Models\Product
 *
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Rockapps\RkLaravel\Models\Category $category
 * @property-read \Rockapps\RkLaravel\Models\Company $company
 * @property-read Collection|\Rockapps\RkLaravel\Models\Order[] $orders
 * @property-read int|null $orders_count
 * @method static Builder|\Rockapps\RkLaravel\Models\ModelBase filter($input = [], $filter = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product newModelQuery()
 * @method static Builder|\Rockapps\RkLaravel\Models\Product newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Product onlyTrashed()
 * @method static Builder|\Rockapps\RkLaravel\Models\ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product query()
 * @method static Builder|\Rockapps\RkLaravel\Models\ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\ModelBase whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Product withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\Product withoutTrashed()
 * @mixin Eloquent
 * @property int $id
 * @property string $name
 * @property string|null $image
 * @property string|null $description
 * @property bool $active
 * @property float $unit_value
 * @property int|null $company_id
 * @property int|null $category_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereActive($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereCategoryId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereDescription($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereCompanyId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereCreatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereDeletedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereImage($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereName($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereUnitValue($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product whereUpdatedAt($value)
 * @property Collection|\Rockapps\RkLaravel\Models\Category[] $categories
 * @property-read int|null $categories_count
 * @property-read Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static Builder|\Rockapps\RkLaravel\Models\Product withAllCategories($categories)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product withAnyCategories($categories)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product withCategories($categories)
 * @method static Builder|\Rockapps\RkLaravel\Models\Product withoutAnyCategories()
 * @method static Builder|\Rockapps\RkLaravel\Models\Product withoutCategories($categories)
 * @property string $type
 * @property string $instance
 * @property string|null $variation_property
 * @property string|null $variation_value
 * @property string|null $weight
 * @property string|null $dimension_height
 * @property string|null $dimension_width
 * @property string|null $dimension_depth
 * @property int|null $main_product_id
 * @property-read Product|null $mainProduct
 * @property-read Collection|Product[] $productsVariations
 * @property-read int|null $products_variations_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Rating[] $ratings
 * @property-read int|null $ratings_count
 * @method static Builder|Product whereDimensionDepth($value)
 * @method static Builder|Product whereDimensionHeight($value)
 * @method static Builder|Product whereDimensionWidth($value)
 * @method static Builder|Product whereInstance($value)
 * @method static Builder|Product whereMainProductId($value)
 * @method static Builder|Product whereType($value)
 * @method static Builder|Product whereVariationProperty($value)
 * @method static Builder|Product whereVariationValue($value)
 * @method static Builder|Product whereWeight($value)
 * @property string|null $apple_product_id
 * @property string|null $google_product_id
 * @method static Builder|Product whereAppleProductId($value)
 * @method static Builder|Product whereGoogleProductId($value)
 * @property float $virtual_units_release
 * @property bool $active_ios
 * @property bool $active_android
 * @method static Builder|Product whereActiveAndroid($value)
 * @method static Builder|Product whereActiveIos($value)
 * @method static Builder|Product whereVirtualUnitsRelease($value)
 * @property string|null $sku
 * @method static Builder|Product whereSku($value)
 * @property-read Collection|\Rockapps\RkLaravel\Models\OrderVirtualUnit[] $ordersVirtualUnit
 * @property-read int|null $orders_virtual_unit_count
 * @property-read Collection|\Rockapps\RkLaravel\Models\Variant[] $variants
 * @property-read int|null $variants_count
 * @property-read Collection|Product[] $productChildren
 * @property-read int|null $product_children_count
 * @property-read Product|null $productParent
 * @property int|null $parent_id
 * @method static Builder|Product whereParentId($value)
 * @property string|null $barcode
 * @method static Builder|Product whereBarcode($value)
 * @property float|null $balance
 * @method static Builder|Product whereBalance($value)
 * @property-read Product|null $parent
 */
class Product extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, HasMedia
{
    use SoftDeletes, Auditable;
    use HasMediaTrait;
    use HasCategories;
    use Rateable;

    public const TYPE_SERVICE_PRESENTIAL = 'SERVICE_PRESENTIAL';
    public const TYPE_SERVICE_REMOTE = 'SERVICE_REMOTE';
    public const TYPE_PRODUCT_VIRTUAL = 'PRODUCT_VIRTUAL';
    public const TYPE_PRODUCT_PHYSICAL = 'PRODUCT_PHYSICAL';
    public const TYPES = [
        self::TYPE_SERVICE_PRESENTIAL,
        self::TYPE_SERVICE_REMOTE,
        self::TYPE_PRODUCT_VIRTUAL,
        self::TYPE_PRODUCT_PHYSICAL,
    ];
    public const TYPE_NAME = [
        self::TYPE_SERVICE_PRESENTIAL => 'Serviço Presencial',
        self::TYPE_SERVICE_REMOTE => 'Serviço Remoto',
        self::TYPE_PRODUCT_VIRTUAL => 'Produto Virtual',
        self::TYPE_PRODUCT_PHYSICAL => 'Produto Físico',
    ];

    public const INSTANCE_MAIN = 'MAIN';
    public const INSTANCE_VARIATION = 'VARIATION';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
        'active' => 'bool',
        'active_android' => 'bool',
        'active_ios' => 'bool',
        'balance' => 'float',
        'company_id' => 'int',
        'dimension_depth' => 'float',
        'dimension_height' => 'float',
        'dimension_width' => 'float',
        'id' => 'int',
        'main_product_id' => 'int',
        'parent_id' => 'int',
        'unit_value' => 'float',
        'virtual_units_release' => 'float',
        'weight' => 'float',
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
        'balance',
        'barcode',
        'company_id',
        'description',
        'dimension_depth',
        'dimension_height',
        'dimension_width',
        'google_product_id',
        'image',
        'instance',
        'main_product_id',
        'name',
        'parent_id',
        'sku',
        'type',
        'unit_value',
        'variation_property',
        'variation_value',
        'virtual_units_release',
        'weight',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
        'active' => 'required|bool',
        'active_android' => 'required|bool',
        'active_ios' => 'required|bool',
        'apple_product_id' => 'nullable',
        'balance' => 'nullable|numeric',
        'barcode' => 'nullable',
        'company_id' => 'nullable|numeric',
        'description' => 'nullable',
        'dimension_depth' => 'nullable|numeric',
        'dimension_height' => 'nullable|numeric',
        'dimension_width' => 'nullable|numeric',
        'google_product_id' => 'nullable',
        'image' => 'nullable',
        'instance' => 'required',
        'main_product_id' => 'nullable|numeric',
        'name' => 'nullable',
        'parent_id' => 'nullable|numeric',
        'sku' => 'nullable',
        'type' => 'required',
        'unit_value' => 'required|numeric',
        'variation_property' => 'nullable',
        'variation_value' => 'nullable',
        'virtual_units_release' => 'required|numeric',
        'weight' => 'nullable|numeric',
        ###### REPLACE-RULES-END ######
        'name' => 'required|string',//|min:5',
        'active' => 'required|boolean',
        'company_id' => 'required|exists:companies,id',
    ];

    protected $guarded = [];

    protected $attributes = [
        'type' => Product::TYPE_PRODUCT_PHYSICAL,
        'instance' => Product::INSTANCE_MAIN,
        'active_ios' => false,
        'active_android' => false,
        'virtual_units_release' => 0,
        'balance' => 0,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o produto.',
        'error.not_found' => 'Produto não encontrado.',
    ];


    public function company(): BelongsTo
    {
        $class = config('rk-laravel.company.model', \Rockapps\RkLaravel\Models\Company::class);
        return $this->belongsTo($class, 'company_id', 'id');
    }

    public function parent(): HasOne
    {
        $class = config('rk-laravel.product.model', __CLASS__);
        return $this->hasOne($class, 'id', 'parent_id');
    }

    public function productsVariations(): HasMany
    {
        $class = config('rk-laravel.product.model', __CLASS__);
        return $this->hasMany($class, 'id', 'parent_id');
    }

    public function orders(): HasMany
    {
        $class = config('rk-laravel.order.model', \Rockapps\RkLaravel\Models\Order::class);
        return $this->hasMany($class, 'id', 'product_id');
    }

    public function ordersVirtualUnit(): HasMany
    {
        $class = config('rk-laravel.order_virtual_unit.model', \Rockapps\RkLaravel\Models\OrderVirtualUnit::class);
        return $this->hasMany($class, 'id', 'product_id');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->keepOriginalImageFormat()
            ->width(640)
//            ->height(232)
            ->sharpen(10);

        $this->addMediaConversion('cover')
            ->keepOriginalImageFormat()
            ->width(1280)
            ->sharpen(10);
    }

    public function attachChildrenProduct($products, $delete_actual = true): array
    {
        if ($delete_actual && !$this->productChildren->isEmpty()) {
            $this->deleteChildren();
        }
        $newProducts = [];
        foreach ($products as $product) {
            $newProduct = new Product($product);
            $newProduct->name = $product['name'] ?? $this->name;
            $newProduct->description = $product['description'] ?? $this->description;
            $newProduct->barcode = $product['barcode'] ?? $this->barcode;
            $newProduct->company_id = $this->company_id;
            $newProduct->parent_id = $this->id;
            $newProduct->unit_value = $this->unit_value;
            $newProduct->save();

            $newProduct->syncCategories($this->categories()->get());
            $newProduct->updateProductVariants($product['variants']);

            if (isset($product['medias_upload']) && is_array($product['medias_upload'])) {
                foreach ($product['medias_upload'] as $media_upload) {
                    Image::storeMediable($media_upload, $newProduct);
                }
            }

//            if (isset($product['stock']) && $product['stock'] != null) {
//                ProductStock::create([
//                    'product_id' => $newProduct->id,
//                    'company_id' => $newProduct->company_id,
//                    'quantity' => $product['stock'],
//                    'mode' => Constant::STOCK_MODE_ADD,
//                ]);
//            }
            $newProducts[] = $newProduct;
        }

        return $newProducts;
    }

    public function updateProductStock(): void
    {
        $this->balance = $this->getBalance();
        $this->save();
        $parent = $this->parent;
        if($parent) {
            $parent->balance = $parent->getBalance();
            $parent->save();
        }
    }

    public function deleteChildren()
    {
        return self::where('parent_id', '=', $this->id)->delete();
    }

    public function updateProductVariants($variants): array
    {
        $allowedVariants = $this->getAllowedVariants();

        foreach ($variants as $variant) {
            if (!in_array($variant, $allowedVariants, true)) {
                $variantObject = Variant::findOrFail($variant);
                throw new ResourceException(
                    "A variante $variantObject->name não pode ser adicionada ao produto nesta categoria."
                );
            }
        }

        if ($this->parent_id) {
            $exist = self::where('parent_id', $this->parent_id)
                ->whereHas('variants', function (Builder $query) use ($variants) {
                    return $query->whereIn('variant_id', $variants);
                })->first();

            if ($exist && $this->id !== $exist->id) {
                /** @var Variant $variants_text */
                $variants_texts = Variant::whereIn('id', $variants)->get()->implode('name', ' x ');
                $msg = 'Já existe um produto filho com as mesmas variantes! ' . $variants_texts;

                throw new ResourceException($msg);
            }
        }

        $variant_array = [];
        foreach ($variants as $variant) {
            $variant_array[$variant] = ['object_type' => config('rk-laravel.product.model', __CLASS__)];
        }
        return $this->variants()->sync($variant_array);
    }

    public function getAllowedVariants(): array
    {
        $productCategories = $this->categories()->get()->pluck('id');
        return Variant::withAnyCategories($productCategories)->get()->pluck('id')->toArray();
    }

    public function variants(): BelongsToMany
    {
        $class = config('rk-laravel.product.model', self::class);
        return $this->belongsToMany(Variant::class, 'object_variants', 'object_id', 'variant_id')
            ->wherePivot('object_type', '=', $class);
    }

    public function getSimilarProducts(): \Illuminate\Support\Collection
    {
        $byCategory = [];
        $similar = self::orWhere('parent_id', $this->parent_id)
            ->orWhere('name', 'like', '%' . $this->name . '%')
            ->orWhere('description', 'like', '%' . $this->description . '%')
            ->get();
        $allProducts = self::all();
        foreach ($allProducts as $product) {
            if ($product->parent_id !== null && $product->hasCategories($this->categories()->get())) {
                $byCategory[] = $product;
            }
        }

        return collect($byCategory)->merge($similar)->unique(function ($product) {
            return $product;
        });
    }

    public function updateBalance()
    {
        if ($this->parent_id) {
            $this->balance = $this->getBalance();
        } else {
            $this->balance = $this->getBalanceChildren();
        }
        return $this->balance;
    }

    public function getBalance(): float
    {
//        $add = $this->stock()->where('mode', ProductStock::MODE_ADD)->sum('quantity');
//        $remove = $this->stock()->where('mode', ProductStock::MODE_REMOVE)->sum('quantity');
//        $sold = $this->stock()->where('mode', ProductStock::MODE_SOLD)->sum('quantity');
//        $cart = $this->stock()->where('mode', ProductStock::MODE_CART)->sum('quantity');

        return 0;
//        return $add - ($remove + $sold + $cart);
    }

    public function getBalanceChildren()
    {
        return $this->productChildren()->sum('balance');
    }

    public function productChildren(): HasMany
    {
        $class = config('rk-laravel.product.model', __CLASS__);
        return $this->hasMany($class, 'parent_id', 'id')->with('variants');
    }

    public function productParent(): HasOne
    {
        $class = config('rk-laravel.product.model', __CLASS__);
        return $this->hasOne($class, 'id', 'parent_id');
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(config('rk-laravel.product.filter', ProductFilter::class));
    }

}
