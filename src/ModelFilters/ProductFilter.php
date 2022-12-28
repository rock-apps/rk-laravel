<?php

namespace Rockapps\RkLaravel\ModelFilters;

use Auth;
use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Constants\Constants;

class ProductFilter extends BaseModelFilter
{
    public $relations = [];
    public $blacklist = ['active'];

    public function setup()
    {
        $user = Auth::getUser();

        if (!$user) {
            return $this->where('active', true)
                ->whereNull('deleted_at');
        }

        if ($user->hasRole(Constants::ROLE_USER)) {
            return $this->where('active', true)
                ->whereNull('deleted_at');
        }

        if ($user->hasRole(Constants::ROLE_ADMIN)) {
            return $this->whitelistMethod('active');
        }

        if ($user->hasRole(Constants::ROLE_COMPANY)) {
            $this->where('company_id', $user->company->id);
        }

        return $this
            ->related('company', 'active', '=', true)
            ->related('company', 'approved', '=', true)
            ->whereHas('company', function (Builder $q) {
                return $q->whereHas('paymentMethods', function (Builder $qq) {
                    return $qq->where('active', true);
                })
                    ->whereHas('shippingMethods', function (Builder $qq) {
                        return $qq->where('active', true);
                    });
            })
            ->where(function (Builder $query) {
                return $query->whereHas('productParent', function (Builder $qq) {
                    return $qq->where('active', true);
                })
                    ->orDoesntHave('productParent');
            })
            ->where('balance', '>', 0)
            ->where(
                'active',
                true
            )//            ->orderByRaw("FIELD(priority, 'HIGH', 'NORMAL', 'LOW')") somente no MySQL
            ;
    }

    ###### REPLACE-FILTERS-START ######
	public function active($value){return $this->whereBool('active', $value); }

	public function activeAndroid($value){return $this->whereBool('active_android', $value); }

	public function activeIos($value){return $this->whereBool('active_ios', $value); }

	public function appleProduct($value){return $this->whereLike('apple_product_id', $value); }

	public function balance($value){ if(is_array($value)) { return $this->whereIn('balance', $value); } return $this->where('balance', $value); }
	public function balanceMin($value){return $this->where('balance', '>=', $value); }
	public function balanceMax($value){return $this->where('balance', '<=', $value); }

	public function barcode($value){return $this->whereLike('barcode', $value); }

	public function company($value){ if(is_array($value)) { return $this->whereIn('company_id', $value); } return $this->where('company_id', $value); }
	public function companyMin($value){return $this->where('company_id', '>=', $value); }
	public function companyMax($value){return $this->where('company_id', '<=', $value); }

	public function description($value){return $this->whereLike('description', $value); }

	public function dimensionDepth($value){ if(is_array($value)) { return $this->whereIn('dimension_depth', $value); } return $this->where('dimension_depth', $value); }
	public function dimensionDepthMin($value){return $this->where('dimension_depth', '>=', $value); }
	public function dimensionDepthMax($value){return $this->where('dimension_depth', '<=', $value); }

	public function dimensionHeight($value){ if(is_array($value)) { return $this->whereIn('dimension_height', $value); } return $this->where('dimension_height', $value); }
	public function dimensionHeightMin($value){return $this->where('dimension_height', '>=', $value); }
	public function dimensionHeightMax($value){return $this->where('dimension_height', '<=', $value); }

	public function dimensionWidth($value){ if(is_array($value)) { return $this->whereIn('dimension_width', $value); } return $this->where('dimension_width', $value); }
	public function dimensionWidthMin($value){return $this->where('dimension_width', '>=', $value); }
	public function dimensionWidthMax($value){return $this->where('dimension_width', '<=', $value); }

	public function googleProduct($value){return $this->whereLike('google_product_id', $value); }

	public function image($value){return $this->whereLike('image', $value); }

	public function instance($value){return $this->whereLike('instance', $value); }

	public function mainProduct($value){ if(is_array($value)) { return $this->whereIn('main_product_id', $value); } return $this->where('main_product_id', $value); }
	public function mainProductMin($value){return $this->where('main_product_id', '>=', $value); }
	public function mainProductMax($value){return $this->where('main_product_id', '<=', $value); }

	public function name($value){return $this->whereLike('name', $value); }

	public function parent($value){ if(is_array($value)) { return $this->whereIn('parent_id', $value); } return $this->where('parent_id', $value); }
	public function parentMin($value){return $this->where('parent_id', '>=', $value); }
	public function parentMax($value){return $this->where('parent_id', '<=', $value); }

	public function sku($value){return $this->whereLike('sku', $value); }

	public function type($value){return $this->whereLike('type', $value); }

	public function unitValue($value){ if(is_array($value)) { return $this->whereIn('unit_value', $value); } return $this->where('unit_value', $value); }
	public function unitValueMin($value){return $this->where('unit_value', '>=', $value); }
	public function unitValueMax($value){return $this->where('unit_value', '<=', $value); }

	public function variationProperty($value){return $this->whereLike('variation_property', $value); }

	public function variationValue($value){return $this->whereLike('variation_value', $value); }

	public function virtualUnitsRelease($value){ if(is_array($value)) { return $this->whereIn('virtual_units_release', $value); } return $this->where('virtual_units_release', $value); }
	public function virtualUnitsReleaseMin($value){return $this->where('virtual_units_release', '>=', $value); }
	public function virtualUnitsReleaseMax($value){return $this->where('virtual_units_release', '<=', $value); }

	public function weight($value){ if(is_array($value)) { return $this->whereIn('weight', $value); } return $this->where('weight', $value); }
	public function weightMin($value){return $this->where('weight', '>=', $value); }
	public function weightMax($value){return $this->where('weight', '<=', $value); }

	###### REPLACE-FILTERS-END ######

    public function isParent($value)
    {
        $isParent = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        if ($isParent) {
            return $this->where(function (Builder $q) {
                $q->whereNull('parent_id')->orWhere('parent_id', 0);
            });
        }

        return $this->whereNotNull('parent_id');
    }

    public function stockMin($value)
    {
        return $this->where('stock', '>=', $value);
    }

    public function stockMax($value)
    {
        return $this->where('stock', '<=', $value);
    }

    public function news($value)
    {
        return $this->where('news_of_week', filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    public function promotional($value)
    {
        if (filter_var($value, FILTER_VALIDATE_BOOLEAN)) {
            return $this
                ->where('promo_value', '>', 0);
        }

        return $this;
    }
}
