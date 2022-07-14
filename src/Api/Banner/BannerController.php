<?php

namespace Rockapps\RkLaravel\Api\Banner;


use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Banner;
use Rockapps\RkLaravel\Transformers\BannerTransformer;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data;

/**
 * @group Banner
 *
 */
class BannerController extends ControllerBase
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function index(BannerIndexRequest $request)
    {
        $class = config('rk-laravel.banner.model', Banner::class);
        $banners = $class::filter($request->all())->get();

        return $this->showAll($banners, 200, config('rk-laravel.banner.transformer', BannerTransformer::class));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param BannerSaveRequest $request
     * @return JsonResponse|Response
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function store(BannerSaveRequest $request)
    {
        DB::beginTransaction();

        $class = config('rk-laravel.banner.model', Banner::class);
        $banner = new $class();
        $banner->fill($request->except(['medias_upload', 'image_upload']));
        $banner->save();

        if ($request->has('image_upload')) {
            $banner->image = $this->addMedia($banner, $request->get('image_upload'));
        }

        $banner->save();

        DB::commit();
        return $this->showOne($banner, 201, config('rk-laravel.banner.transformer', BannerTransformer::class));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse|Response
     */
    public function show($id)
    {
        /** @var Banner $banner */
        $class = config('rk-laravel.banner.model', Banner::class);
        $banner = $class::filter()->findOrFail($id);
        return $this->showOne($banner, 200, config('rk-laravel.banner.transformer', BannerTransformer::class));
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
        $class = config('rk-laravel.banner.model', Banner::class);
        $banner = $class::filter()->findOrFail($id);

        $banner->fill($request->except(['medias_upload', 'image_upload']));

        if ($request->has('image_upload')) {
            $banner->image = $this->addMedia($banner, $request->get('image_upload'));
        }

        $banner->save();
        $this->addMedias($banner, $request->get('medias_upload'));

        DB::commit();
        return $this->showOne($banner, 200, config('rk-laravel.banner.transformer', BannerTransformer::class));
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
        $class = config('rk-laravel.banner.model', Banner::class);
        $banner = $class::filter()->findOrFail($id);
        $banner->media()->delete();
        $banner->refresh();
        $banner->delete();

        return $this->successDelete();
    }
}
