<?php

namespace Rockapps\RkLaravel\TemplateMailable;

use Rockapps\RkLaravel\Models\User;
use Spatie\MailTemplates\TemplateMailable;
use Throwable;

class CustomerBirthdayMail extends TemplateMailable
{
    public string $name;

    public function __construct(User $user)
    {
        $this->name = $user->name;
    }

    /**
     * @return string
     * @throws Throwable
     */
    public function getHtmlLayout(): string
    {
//        return '<header>GWL!</header>{{{ body }}}<footer>Copyright 2022</footer>';
        $data = 'YEAH';
        return view('mailLayout.main', [])->render();
//        $pathToLayout = storage_path('mail-layouts/main.html');
//        return file_get_contents($pathToLayout);
    }
}
