<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Menu;

use Illuminate\Support\Str;
use Rockapps\RkLaravel\Services\FakerService;
use Rockapps\RkLaravel\Traits\WhenTrait;

class Routes
{
    use WhenTrait;

    public string $id = '';
    public string $path = '';
    public string $request = '';

    public function __construct(string $path, string $request, string $id = '')
    {
        $this->id = $id ?: FakerService::randomString();
        $this->path = $path;
        $this->request = $request;
    }

    public static function create(string $path, string $request, string $id = ''): self
    {
        return new self($path, $request, $id);
    }

    public function toArray():array
    {
        return [
            'id' => $this->id,
            'path' => Str::substr($this->path,0,1) === '/' ? Str::substr($this->path,1) : $this->path,
            'request' => $this->request,
        ];
    }

}
