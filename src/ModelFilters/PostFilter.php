<?php

namespace Rockapps\RkLaravel\ModelFilters;


use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Models\Post;

class PostFilter extends BaseModelFilter
{
    public $relations = [];

    public function setup()
    {
        $user = \Auth::getUser();

        if ($user && $user->hasRole(Constants::ROLE_ADMIN)) {
            return $this;
        }

        return $this->where('status', Post::STATUS_APPROVED)
            ->whereDate('start_at', '<=', now())
            ->whereDate('end_at', '>=', now());
    }

    public function title($value){return $this->whereLike('title', $value); }
    public function heading($value){return $this->whereLike('heading', $value); }
    public function slug($value){return $this->whereLike('slug', $value); }
    public function type($value){return $this->whereLike('type', $value); }
    public function content($value){return $this->whereLike('content', $value); }
    public function status($value){return $this->whereLike('status', $value); }
    public function ownerType($value){return $this->where('owner_type', $value); }
    public function owner($value){return $this->where('owner_id', $value); }
    public function visibility($value){return $this->whereLike('visibility', $value); }
    public function postedAt($value){return $this->whereDate('posted_at', $value); }
    public function approvedAt($value){return $this->whereDate('approved_at', $value); }
    public function category($value){return $this->where('category_id', $value); }
    public function priority($value){return $this->where('priority_id', $value); }
    public function startAt($value){return $this->whereDate('start_at', $value); }
    public function endAt($value){return $this->whereDate('end_at', $value); }

}
