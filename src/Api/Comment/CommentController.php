<?php

namespace Rockapps\RkLaravel\Api\Comment;

use Exception;
use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\ModelFilters\CommentFilter;
use Rockapps\RkLaravel\Models\Comment;
use Rockapps\RkLaravel\Notifications\CommentDeleted;
use Rockapps\RkLaravel\Transformers\CommentTransformer;

/**
 * @group Comment
 *
 * Comment API Requests
 */
class CommentController extends ControllerBase
{
    /**
     * Get All Comments
     *
     * @return \Illuminate\Http\JsonResponse
     * @transformerCollection \Rockapps\RkLaravel\Transformers\CommentTransformer
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index()
    {
        /** @var Collection $comments */
        $comments = Comment::filter(request()->all(), CommentFilter::class)->get();

        return $this->showAll($comments, 200, CommentTransformer::class);
    }


    /**
     * Get specific Comment
     *
     * @param int $id
     *
     * @return \Illuminate\Http\JsonResponse
     * @transformer \Rockapps\RkLaravel\Transformers\CommentTransformer
     */
    public function show($id)
    {
        /** @var Comment $comment */
        $comment = Comment::whereId($id)->filter([], CommentFilter::class)->firstOrFail();

        return $this->showOne($comment, 200);
    }

    /**
     * Update Comment
     * @param CommentSaveRequest $request
     * @param int $id
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data
     * @transformer \Rockapps\RkLaravel\Transformers\CommentTransformer
     */
    public function update(CommentSaveRequest $request, $id)
    {
        /** @var Comment $comment */
        $comment = Comment::whereId($id)->filter([], CommentFilter::class)->firstOrFail();
        $comment->fill($request->except('medias_upload'));
        $comment->save();
        $this->addMedias($comment, $request->get('medias_upload'));

        return $this->showOne($comment, 200);
    }

    /**
     * Delete Comment
     *
     * @param int $id
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        /** @var Comment $comment */
        $comment = Comment::whereId($id)->filter([], CommentFilter::class)->firstOrFail();
        $comment->delete();

        if (method_exists($comment->commenter, 'notify')) {
            $comment->commenter->notify(new CommentDeleted($comment));
        }

        return $this->successDelete();
    }

    /**
     * Create new Comment
     *
     * @transformer \Rockapps\RkLaravel\Transformers\CommentTransformer
     * @authenticated
     * @param CommentSaveRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig
     * @throws \Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data
     */
    public function store(CommentSaveRequest $request)
    {
        $comment = new Comment($request->all());
        $comment->commenter_id = \Auth::getUser()->id;
        $comment->commenter_type = get_class(\Auth::getUser());
        $comment->save();
        $this->addMedias($comment, $request->get('medias_upload'));

        return $this->showOne($comment, 201, CommentTransformer::class);
    }

    /**
     * Restore Deleted Comment
     *
     * @transformer \Rockapps\RkLaravel\Transformers\CommentTransformer
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @queryParam id required The id of the object.
     */
    public function restore($id)
    {
        /** @var Comment $comments */
        $comments = Comment::whereId($id)->filter([], CommentFilter::class)->firstOrFail();
        $comments->restore();

        return $this->showOne($comments, 200, CommentTransformer::class);
    }
}
