<?php

namespace Rockapps\RkLaravel\Api\Company;


use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Transformers\CompanyTransformer;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data;

/**
 * @group Company
 *
 */
class CompanyController extends ControllerBase
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function index(Request $request): JsonResponse
    {
        $class = config('rk-laravel.company.model', Company::class);
        $companys = $class::filter($request->all())->get();

        return $this->showAll($companys, 200, config('rk-laravel.company.transformer', CompanyTransformer::class));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CompanySaveRequest $request
     * @return JsonResponse|Response
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function store(CompanySaveRequest $request)
    {
        DB::beginTransaction();

        /** @var Company $company */
        $class = config('rk-laravel.company.model', Company::class);
        $company = new $class();
        $company->fill($request->except(['medias_upload', 'logo_upload']));
        $company->save();

        if ($request->has('logo_upload'))
            $company->logo = $this->addMedia($company, $request->get('logo_upload'));
        $company->save();

        DB::commit();
        return $this->showOne($company, 201, config('rk-laravel.company.transformer', CompanyTransformer::class));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse|Response
     */
    public function show($id)
    {
        /** @var Company $company */
        $class = config('rk-laravel.company.model', Company::class);
        $company = $class::whereId($id)->firstOrFail();
        return $this->showOne($company, 200, config('rk-laravel.company.transformer', CompanyTransformer::class));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse|Response
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        $class = config('rk-laravel.company.model', Company::class);
        $company = $class::findOrFail($id);

        $company->fill($request->except(['medias_upload', 'logo_upload']));

        if ($request->has('logo_upload'))
            $company->logo = $this->addMedia($company, $request->get('logo_upload'));
        $company->save();
        $this->addMedias($company, $request->get('medias_upload'));

        DB::commit();
        return $this->showOne($company, 200, config('rk-laravel.company.transformer', CompanyTransformer::class));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse|Response
     * @throws Exception
     */
    public function destroy($id)
    {
        $class = config('rk-laravel.company.model', Company::class);
        $company = $class::filter()->whereId($id)->firstOrFail();
        $company->media()->delete();
        $company->refresh();
        $company->delete();

        return $this->successDelete();
    }
}
