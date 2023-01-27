<?php

namespace Rockapps\RkLaravel\Api;

use Auth;
use Cache;
use DB;
use Dingo\Api\Http\Request;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;
use Rockapps\RkLaravel\Exceptions\RequestValidationException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Image;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Services\AuditService;
use Rockapps\RkLaravel\Services\CheckObjectPermissionService;
use Rockapps\RkLaravel\Transformers\AuditTransformer;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;

class ControllerBase extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public array $summary = [];

    protected function errorResponse($message, $code): JsonResponse
    {
        return response()->json([
            'error' => $message,
            'code' => $code
        ], $code);
    }

    /**
     * @param Validator $validator
     * @param string $message
     * @param int $code
     * @return bool
     */
    public function checkValidator($validator, $message = 'Requisiçao Inválida', $code = 500): bool
    {
        if ($validator->errors()->count()) {
            throw new RequestValidationException($message, $validator->errors());
        }
        return true;
    }

    /**
     * @param ModelBase|HasMediaTrait|HasMedia $object
     * @param array|string $media_uploads
     * @return array
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function addMedias($object, $media_uploads = []): array
    {
        $media_obj = [];
        if (!isset($object->id)) throw new ResourceException('O objeto precisa ser criado antes de anexar uma mídia');

        if (!$media_uploads) return $media_obj;

        if (is_string($media_uploads)) $media_uploads = [$media_uploads];


        $images = [];
        foreach ($media_uploads as $media_upload) {
            if (is_array($media_upload)) {
                $item = collect($media_upload);
                $new_image = Image::storeMediable(
                    $item->get('base64'),
                    $object,
                    $item->get('collection', 'default'),
                    $item->get('extension'),
                    $item->get('name'),
                    $item->get('width'),
                    $item->get('height'),
                    $item->get('sharpen')
                );
            } else {
                $new_image = Image::storeMediable($media_upload, $object);
            }
            if ($new_image) $images[] = $new_image;
        }

        return $images;
    }

    /**
     * @param ModelBase|HasMediaTrait|HasMedia $object
     * @param array $medias_collection_upload
     * @return array|null
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function addMediasCollection($object, $medias_collection_upload): ?array
    {
        if (!$medias_collection_upload) return null;
        if (!$object->id) throw new ResourceException('O objeto precisa ser criado antes de anexar uma mídia');

        $images = [];
        foreach ($medias_collection_upload as $item) {
            $item = collect($item);
            $images[] = Image::storeMediable(
                $item->get('base64'),
                $object,
                $item->get('collection'),
                $item->get('extension'),
                $item->get('name'),
                $item->get('width'),
                $item->get('height'),
                $item->get('sharpen')
            );
        }
        return $images;
    }

    /**
     * @param BelongsToMany $object_relation
     * @param array $items
     * @param string $object_type
     * @return array
     */
    public function syncVariants(BelongsToMany $object_relation, ?array $items = [], $object_type = null): array
    {
        $items = collect($items);

        if (is_numeric($items->first())) {

            DB::table('object_variants')
                ->where('object_type', '=', $object_type)
                ->where('object_id', '=', $object_relation->getParent()->id)
                ->delete();
            foreach ($items as $item) {
                $object_relation->attach($item, ['object_type' => $object_type]);
            }
            return $object_relation->sync($items->toArray(), true);
        }
        if (is_array($items->first())) {
            return $object_relation->sync($items->pluck('id')->toArray());
        }
        return [];
    }

    /**
     * @param ModelBase|HasMediaTrait|HasMedia $object
     * @param $media_upload
     * @return string
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function addMedia(ModelBase $object, $media_upload): ?string
    {
        if ($media_upload) {
            if (!$object->id) throw new ResourceException('O objeto precisa ser criado antes de anexar uma mídia');
            $path = Image::storeMediable($media_upload, $object);
            if ($path) return $path->getUrl();
        }
        return null;
    }


    protected function successDelete($data = ['message' => 'ok'], $code = 200): JsonResponse
    {
        $data = $this->processMeta($data);
        return $this->successResponse($data, $code);
    }

    protected function successResponse($data, $code = 200): JsonResponse
    {
        $data = $this->processMeta($data);
        $data['summary'] = $this->summary;
        return response()->json($data, $code);
    }

    protected function successResponseOk(): JsonResponse
    {
        $data = $this->processMeta(['status' => 'ok']);
        return response()->json($data);
    }

    protected function showOne(Model $model, $code = 200, $transformer = null, $cache_tags = null, $cache_key = null): JsonResponse
    {
        if ($cache_key) {
            $cached = Cache::tags($cache_tags)->get($cache_key);
            if ($cached) {
                return $this->successResponse($cached, $code);
            }
        }

        $data = $this->transformData($model, $transformer);

        if ($cache_key) {
            Cache::tags($cache_tags)->put($cache_key, $data, config('rk-laravel.cache.parameters.ttl', 60));
        }

        return $this->successResponse($data, $code);
    }

    protected function transformData($data, $transformer = null): array
    {
        if (!$transformer) {

            if ($data instanceof Collection || $data instanceof LengthAwarePaginator) {
                if (!$data->count()) return ['data' => []];
                $elements = explode('\\', get_class($data->first()));
            } else {
                $elements = explode('\\', get_class($data));
            }

            if ($elements[0] === 'Rockapps') {
                $transformer = '\\Rockapps\\RkLaravel\\Transformers\\' . $elements[3] . 'Transformer';
            } else if ($elements[1] === 'Models') {
                $transformer = '\\App\\Transformers\\' . $elements[2] . 'Transformer';
            } else {
                if (!is_object($data->first())) {
                    throw new ResourceException('Página inválida');
                }
                $elements = explode('\\', get_class($data->first()));
                $transformer = '\\App\\Transformers\\' . $elements[2] . 'Transformer';
            }
        }
        return fractal($data, new $transformer)->toArray();
    }

    private function processMeta($data)
    {
        if (!array_key_exists('meta', $data)) $data['meta'] = [];
        if (!array_key_exists('messages', $data['meta'])) $data['meta']['messages'] = [];

        try {
            $data['meta']['messages'] = app('meta-bag')->toArray();
            app('meta-bag')->clear();
        } catch (Exception $e) {
//            dump($e);
        }

        return $data;
    }

    private function message($message, $code): JsonResponse
    {
        return response()->json(['message' => $message], $code);
    }

    private function trackAudit(Request $request)
    {
        $only_values = $request->get('only_values');
        $field = $request->get('field');
        $object = $request->get('auditable_type')::findOrFail($request->get('auditable_id'));

        $this->checkObjectPermission($object);
        $data = AuditService::filterByAttribute($object, $field, $only_values);

        if ($only_values) {
            return $this->showData(collect($data));
        }

        return $this->showAll($data, 200, AuditTransformer::class);
    }

    /**
     * @param ModelBase $object
     * @param string $action
     * @param bool $throw_exception
     * @return mixed
     */
    private function checkObjectPermission($object, $action = CheckObjectPermissionService::ACTION_READ, $throw_exception = true)
    {
        /** @var CheckObjectPermissionService $service */
        $service = config('rk-laravel.permission.object.service', CheckObjectPermissionService::class);

        // Dispara exception on failure
        return $service::run(Auth::getUser(), $object, $action, $throw_exception);
    }

    protected function showData(Collection $data, $code = 200)
    {
        return $this->successResponse(['data' => $data], $code);
    }

    /**
     * @param Collection $collection
     * @param int $code
     * @param null $transformer
     * @param array $cache_tags
     * @param null $cache_key
     * @return JsonResponse
     * @throws ValidationException
     */
    protected function showAll(Collection $collection, $code = 200, $transformer = null, $cache_tags = null, $cache_key = null): JsonResponse
    {
        if ($cache_key) {
            $cached = Cache::tags($cache_tags)->get($cache_key);
            if ($cached) {
                return $this->successResponse($cached, $code);
            }
        }

        if ($collection->isEmpty()) {
            return $this->successResponse(['data' => []], $code);
        }
        $collection = $this->paginate($collection);

        $data = $this->transformData($collection, $transformer);

        if ($cache_key) {
            Cache::tags($cache_tags)->put($cache_key, $data, config('rk-laravel.cache.parameters.ttl', 60));
        }

        return $this->successResponse($data, $code);
    }

    /**
     * @param Collection $collection
     * @return LengthAwarePaginator|Collection
     * @throws ValidationException
     */
    protected function paginate(Collection $collection)
    {
        $rules = [
            'per_page' => 'integer|min:2'
        ];

        \Validator::validate(request()->all(), $rules);
        $page = LengthAwarePaginator::resolveCurrentPage();

        $per_page = null;
        if (request()->has('per_page')) {
            $per_page = (int)request()->per_page;
        }
        if (!$per_page) {
            return $collection;
        }

        $results = $collection->slice(($page - 1) * $per_page, $per_page)->values();

        $paginated = new LengthAwarePaginator($results, $collection->count(), $per_page, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);

        $paginated->appends(request()->all());

        return $paginated;
    }
}
