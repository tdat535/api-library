<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    //
    // public function __construct()
    // {
    //     $this->middleware('auth:api', ['except' => ['login', 'logout']]);
    // }

    public function index()
    {
        try {

            $data = User::orderBy('input_date', 'desc')->get()->map(function ($user) {
                return [
                    "UserId" => $user->user_id,
                    "Username" => $user->username,
                    "RealName" => $user->realname,
                    "PhoneNumber" => null,
                    "UpdatedAt" => $user->last_update,
                    "UpdatedBy" => "Cô Đào",
                    "IsLocked" => 0,
                ];
            });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    protected function createNewToken($token)
    {
        return response()->json([
            'token' => 'Bearer ' . $token,
            'expires_in' => Auth::factory()->getTTL() * 60,
            // 'user' => auth()->user()
        ]);
    }
}
