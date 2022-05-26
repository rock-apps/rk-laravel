<?php

namespace Rockapps\RkLaravel\Http\Controllers\Auth;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Http\Controllers\BaseController;

class LogoutController extends BaseController
{
    use AuthenticatesUsers;

    /**
     * Attempt to log the user into the application.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    protected function index(Request $request)
    {
        \Auth::guard('web')->logout();
        return redirect('/');
    }

}
