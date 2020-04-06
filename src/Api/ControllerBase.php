<?php

namespace Rockapps\RkLaravel\Api;

use Rockapps\RkLaravel\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Collection;
use Illuminate\Validation\Validator;
use JWTAuth;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class ControllerBase extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /** @var User $currentUser */
    protected $currentUser;

    public function __construct()
    {
        try {
            if (!$this->currentUser = JWTAuth::parseToken()->authenticate()) {
                return $this->errorResponse('user_not_found', 404);
            }

        } catch (TokenExpiredException $e) {
            return $this->errorResponse('Token Expirado', 403);
        } catch (TokenInvalidException $e) {
            return $this->errorResponse('Token Inválido', 403);
        } catch (JWTException $e) {
            return $this->errorResponse('Token Ausente', 403);
        }
        return true;
    }

    protected function errorResponse($message, $code)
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
    public function checkValidator($validator, $message = 'Requisiçao Inválida', $code = 500)
    {
        if ($validator->errors()->count()) {
            throw new ResourceException($message, $validator->errors());
        }
        return true;
    }

    protected function successDelete($data = '', $code = 200)
    {
        if (!$data) {
            $data = ['message' => 'ok'];
        }
        return $this->successResponse($data, $code);
    }

    protected function successResponse($data, $code)
    {
        return response()->json($data, $code);
    }

    protected function showAll(Collection $collection, $code = 200, $transformer = null)
    {
        if ($collection->isEmpty()) {
            return $this->successResponse(['data' => $collection], $code);
        }
        $collection = $this->transformData($collection, $transformer);
        return $this->successResponse($collection, $code);
    }

    protected function transformData($data, $transformer = null)
    {
        if (!$transformer) {
            $elements = explode('\\', get_class($data));
            if ($elements[1] === 'Models') {
                $transformer = '\\App\\Transformers\\' . $elements[2] . 'Transformer';
            } else {
                $elements = explode('\\', get_class($data->first()));
                $transformer = '\\App\\Transformers\\' . $elements[2] . 'Transformer';
            }
        }
        $transformation = fractal($data, new $transformer);
        return $transformation->toArray();
    }

    protected function showData(Collection $data, $code = 200)
    {
        return $this->successResponse(['data' => $data], $code);
    }

    protected function showOne(Model $model, $code = 200, $transformer = null)
    {
        $model = $this->transformData($model, $transformer);

        return $this->successResponse($model, $code);
    }

    private function message($message, $code)
    {
        return response()->json(['message' => $message], $code);
    }

}
