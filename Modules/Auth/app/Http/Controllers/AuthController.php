<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\User\Models\User;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        $request->validate([
           'username' => 'required|exists:users,username',
           'password' => 'required|min:6',
        ]);

        $user = User::query()->where('username', $request->username)->first();

        if (!$user) {
            return response()->json([
                'message' => 'کاربری با این مشخصات وجود ندارد!',
            ] , 422);
        }

        if(!Hash::check($request->password, $user->password))
        {
            return response()->json([
                'message' => 'کاربری با این مشخصات وجود ندارد!',
            ] , 422);
        }

        if(!$user->is_active)
        {
            return response()->json([
                'message' => 'شما حق ورود ندارید',
            ] , 422);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'با موفقیت وارد شدید',
            'data' => [
                'user' => $user,
                'token' => $token
                ]
        ] , 200);

    }


    public function register(Request $request)
    {

        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
        ]);

        $user = User::query()->create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status' => 'success',
            'message' => 'شما با موفقیت ثبت نام کردید',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ] , 200);

    }

    public function logout()
    {
        \auth()->user()->tokens()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'با موفقیت خارج شدید'
        ]);
    }

}
