<?php

namespace Rockapps\RkLaravel\Api\TrackAttributes;


use DB;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\TrackAttributes;
use Rockapps\RkLaravel\Transformers\TrackAttributesTransformer;

/**
 * @group TrackAttributes
 *
 */
class TrackAttributesController extends ControllerBase
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index(Request $request)
    {
        $class = config('rk-laravel.track_attributes.model', TrackAttributes::class);
        $track_attributes = $class::filter($request->all())->get();

        return $this->showAll($track_attributes, 200, config('rk-laravel.track_attributes.transformer', TrackAttributesTransformer::class));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param TrackAttributesSaveRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    public function store(TrackAttributesSaveRequest $request)
    {
        DB::beginTransaction();

        $class = config('rk-laravel.track_attributes.model', TrackAttributes::class);
        $track_attribute = new $class();
        $track_attribute->fill($request->all());
        $track_attribute->save();

        DB::commit();
        return $this->showOne($track_attribute, 201, config('rk-laravel.track_attributes.transformer', TrackAttributesTransformer::class));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    public function show($id)
    {
        /** @var TrackAttributes $track_attribute */
        $class = config('rk-laravel.track_attributes.model', TrackAttributes::class);
        $track_attribute = $class::filter()->findOrFail($id);
        return $this->showOne($track_attribute, 200, config('rk-laravel.track_attributes.transformer', TrackAttributesTransformer::class));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        $class = config('rk-laravel.track_attributes.model', TrackAttributes::class);
        $track_attribute = $class::filter()->findOrFail($id);

        $track_attribute->fill($request->all());
        $track_attribute->save();

        DB::commit();
        return $this->showOne($track_attribute, 200, config('rk-laravel.track_attributes.transformer', TrackAttributesTransformer::class));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     * @throws \Exception
     */
    public function destroy($id)
    {
        $class = config('rk-laravel.track_attributes.model', TrackAttributes::class);
        $track_attribute = $class::filter()->findOrFail($id);
        $track_attribute->delete();

        return $this->successDelete();
    }
}
