<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Auth\Events\UserRegistered;
use Modules\Auth\Http\Requests\RegisterRequest;
use Modules\Auth\Services\UserService;
use Modules\Auth\Transformers\UserResource;

class RegisterController extends Controller
{
    public function __construct(private readonly UserService $users)
    {

    }
    public function __invoke(RegisterRequest $request)
    {
        $user = $this->users->create($request->toObject());
        /** @var \Tymon\JWTAuth\JWTGuard $guard */
        $guard = auth('api');

        $token = $guard->attempt($request->only(['email', 'password']));
        event(new UserRegistered($user->id, $user->email));

        return $this->responseCreated([
            'user' => new UserResource($user),
            'token' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => $guard->factory()->getTTL() * 60,
            ],
        ]);
    }
}
