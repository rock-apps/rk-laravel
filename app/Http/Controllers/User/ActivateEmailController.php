<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;

class ActivateEmailController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the profile for the given user.
     *
     * @param $token
     * @return View
     */
    public function index($token)
    {
        $id = explode('-', $token)[1] - 100;
        /** @var User $user */
        $user = User::query()
            ->where('id', $id)
            ->first();

        if ($user) {
            $user->verified = 1;
            $user->saveOrException();
        }
        return view('user.activateEmail', ['user' => $user]);
    }
}
