<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\PostBlock;

class PostTransformer extends TransformerBase
{
    /**
     * @param Post $post
     * @return array
     */
    public function transform(Post $post)
    {
        return [
            '_class' => get_class($post),
            'id' => $post->id,
            'title' => $post->title,
            'heading' => (string)$post->heading,
            'slug' => $post->slug,
            'status' => $post->status,
            'status_name' => Post::STATUS_NAME[$post->status],
            'visibility' => $post->visibility,
            'blocks' => $post->blocks->map(function (PostBlock $block) {
                return $block->transform(PostBlockTransformer::class);
            }),
            'content' => (string)$post->content,
            'type' => (string)$post->type,
            'owner_id' => (string)$post->owner_id,
            'owner_type' => $post->owner_type,
            'owner' => $post->owner ? $post->owner->transform() : null,
            'category' => $post->categoryOption ? $post->categoryOption->transform() : null,
            'category_id' => $post->category_id,
            'category_name' => $post->categoryOption ? $post->categoryOption->name : null,
            'priority_id' => $post->priority_id,
            'priority' => $post->priorityOption ? $post->priorityOption->transform() : null,
            'priority_name' => $post->priorityOption ? $post->priorityOption->name : null,
            'posted_at' => (string)$post->posted_at,
            'approved_at' => (string)$post->approved_at,
            'start_at' => (string)$post->start_at,
            'end_at' => (string)$post->end_at,
            'medias' => $this->transformMedias($post),
            'created_at' => (string)$post->created_at,
            'updated_at' => (string)$post->updated_at,
            'deleted_at' => isset($post->deleted_at) ? (string)$post->deleted_at : null,
        ];
    }
}
