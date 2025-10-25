<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

// use Illuminate\Routing\Controllers\HasMiddleware;
// use Illuminate\Routing\Controllers\Middleware;

class AuthController extends Controller
{

    /**
     * Register a User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors()->toJson(), 400);
        }

        $user = new User;
        $user->name = request()->name;
        $user->email = request()->email;
        $user->password = $request->password;
        $user->save();

        return response()->json($user, 201);
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|max:150',
            'password' => 'required',
        ]);

        if (!$token = JWTAuth::attempt($credentials)) {
            return errorResponse(message: "Tài khoản hoặc mật khẩu không chính xác!", code: 400);
        }

        $user = Auth::guard('api')->user();

        if ($user->role === UserEnum::ROLE_CUSTOMER) {
            return errorResponse(message: "Tài khoản không tồn tại trên hệ thống!", code: 403);
        }

        return $this->respondWithToken($token, "Đăng nhập thành công.");
    }

    public function me()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            return successResponse("Lấy thông tin tài khoản thành công.", $user);
        } catch (\Exception $e) {
            return errorResponse(message: 'Token is invalid or expired.', code: 401);
        }
    }

    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return successResponse("Đăng xuất thành công.");
        } catch (\Exception $e) {
            return errorResponse("Đăng xuất thất bại.", 500);
        }
    }

    public function refreshToken()
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());
            return $this->respondWithToken($newToken, "Làm mới token thành công.");
        } catch (JWTException $e) {
            return errorResponse("Token is invalid or expired.", 401);
        }
    }

    private function respondWithToken($token, $message = "Thành công.")
    {
        return successResponse($message, [
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => Auth::factory()->getTTL() * 60, // giây
        ]);
    }
}
