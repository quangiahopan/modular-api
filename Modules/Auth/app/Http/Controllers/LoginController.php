<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
        // Handle the login logic here
        // For example, validate the request and authenticate the user

        return response()->json(['message' => trans('auth.failed')]);
    }
}
