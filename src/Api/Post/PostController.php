<?php

namespace Rockapps\RkLaravel\Api\Post;

use Exception;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Traits\Api\CommentController;
use Rockapps\RkLaravel\Traits\Api\FavoriteController;
use Rockapps\RkLaravel\Traits\Api\RateController;

/**
 * @resource Post
 * @group Posts
 *
 * Post API Requests
 */
class PostController extends ControllerBase
{
    use FavoriteController;
    use RateController;
    use CommentController;

    public ?string $model = Post::class;

    /**
     * Get All Posts
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\PostTransformer
     * @param PostIndexRequest $request
     * @return JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index(PostIndexRequest $request)
    {
        $class = config('rk-laravel.post.model', Post::class);
        $posts = $class::filter($request->all())->get();

        return $this->showAll($posts, 200);
    }

    /**
     * Create new Post
     *
     * @transformer \Rockapps\RkLaravel\Transformers\PostTransformer
     * @authenticated
     * @param PostSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function store(PostSaveRequest $request)
    {
        $class = config('rk-laravel.post.model', Post::class);
        $post = new $class($request->all());

        if (!$request->get('owner_type')) {
            $post->owner_type = config('rk-laravel.user.model');
        }
        if (!$request->get('owner_id')) {
            $post->owner_id = \Auth::getUser()->id;
        }

        $post->save();
        $this->addMedias($post, $request->get('medias_upload'));

        return $this->showOne($post, 201);
    }

    /**
     * Get specific Post
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PostTransformer
     * @queryParam id required The id of the post.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @var Post $post */
        $class = config('rk-laravel.post.model', Post::class);
        $post = $class::filter()->findOrFail($id);

        return $this->showOne($post, 200);
    }

    /**
     * Update Post
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PostTransformer
     * @param PostSaveRequest $request
     * @queryParam id required The id of the post.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(PostSaveRequest $request, $id)
    {
        $class = config('rk-laravel.post.model', Post::class);
        $post = $class::filter()->findOrFail($id);
        $post->fill($request->all());
        $post->save();
        $this->addMedias($post, $request->get('medias_upload'));
        return $this->showOne($post, 200);
    }

    /**
     * Delete Post
     *
     * @authenticated
     * @queryParam id required The id of the Post.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var Post $post */
        $class = config('rk-laravel.post.model', Post::class);
        $post = $class::filter()->findOrFail($id);

        $post->delete();

        return $this->successDelete();
    }
}
