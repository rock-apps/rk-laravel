<?php

namespace Rockapps\RkLaravel\Traits;

use Rockapps\RkLaravel\Interfaces\CommenterInterface;
use Rockapps\RkLaravel\Models\Comment;

/**
 * Trait Commentable
 * @package Rockapps\RkLaravel\Traits
 *
 */
trait Commentable
{
    public function isCommentedBy(CommenterInterface $commenter): bool
    {
        /** @var Comment $class */
        $class = config('rk-laravel.comment.model',Comment::class);
        return (bool)$class::query()
            ->where('commentable_type', \get_class($this))
            ->where('commentable_id', $this->id)
            ->where('commenter_type', \get_class($commenter))
            ->where('commenter_id', $commenter->id)->get()->count();
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        /** @var Comment $class */
        $class = config('rk-laravel.comment.model',Comment::class);
        return $this->morphMany($class, 'commentable');
    }
}
