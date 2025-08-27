<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\LogoutRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\RefreshToken;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Config;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Facades\JWTFactory;

use function PHPSTORM_META\type;

class AuthenticateController extends Controller
{

    public function register(RegisterRequest $request)
    {
        try {

            $data = User::create([
                'username' => $request->input('Username'),
                'passwd' => $request->input('Password'),
                'realname' => $request->input('Realname')
            ]);

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse($exception->getMessage(), 404);
        } catch (QueryException $exception) {
            return $this->errorResponse($exception->getMessage(), 500);
        }
    }

    public function login(LoginRequest $request)
    {
        $credentials = [
            'username' => $request->input('Username'),
            'password' => $request->input('Password'),
        ];

        if (!$token = auth()->attempt($credentials)) {
            return $this->errorResponse('Unauthorized', 401);
        }

        // $accessToken = JWTAuth::claims(['type' => 'access'])->fromUser(auth()->user());
        // $refreshToken = JWTAuth::claims(['type' => 'refresh'])->fromUser(auth()->user());


        $refreshToken = $this->createRefreshToken();


        return $this->createNewToken($token, $refreshToken);

    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(LogoutRequest $request)
    {
        try {


            $refreshToken = $request->input('RefreshToken');
            JWTAuth::setToken($refreshToken)->invalidate();
            RefreshToken::findOrFail($refreshToken)->deleteOrFail();

            auth()->logout();

            return $this->successResponse('User successfully signed out');

        } catch (QueryException $exception) {
            return $this->errorResponse($exception->getMessage(), 500);
        } catch (\Throwable $th) {
            Log::error('Error during logout: ', [$th->getMessage()]);
            return $this->errorResponse('Unauthorized', 401);
        }

    }

    public function refresh(LogoutRequest $request)
    {
        try {

            $refreshToken = $request->input('RefreshToken');
            RefreshToken::findOrFail($refreshToken);

            $payload = JWTAuth::getJWTProvider()->decode($refreshToken);

            if ($payload['type'] !== 'refresh') {
                return $this->errorResponse('Only refresh token can be used to refresh access token', 401);
            }

            $user = User::findOrFail($payload['sub']);
            auth()->login($user);
            $newAccessToken = JWTAuth::claims(['type' => 'access'])->fromUser(auth()->user());

            return $this->createNewToken($newAccessToken);

        } catch (TokenExpiredException $e) {
            return $this->errorResponse($e->getMessage(), 401);
        } catch (TokenBlacklistedException $e) {
            return $this->errorResponse($e->getMessage(), 401);
        } catch (QueryException $exception) {
            return $this->errorResponse($exception->getMessage(), 500);
        }
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userProfile()
    {
        $user = auth()->user();

        $data = [
            "UserId" => $user['user_id'],
            "Username" => $user['username'],
            "Realname" => $user['realname'],
            "Email" => $user['email'],
        ];

        return $this->successResponse($data);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createNewToken($accessToken, $refreshToken = null)
    {
        $user = auth()->user();

        return $refreshToken ?
            $this->successResponse([
                'AccessToken' => $accessToken,
                'RefreshToken' => $refreshToken,
                'TokenType' => 'bearer',
                // 'ExpiresIn' => Auth::factory()->getTTL() * 60,
                'User' => [
                    "UserId" => $user['user_id'],
                    "Username" => $user['username'],
                    "Realname" => $user['realname'],
                    "Email" => $user['email'],
                    "UserImage" => $user['user_image'],
                    "SocialMedia" => $user['social_media'],
                    "UserType" => $user['user_type'],
                ]
            ])
            :
            $this->successResponse([
                'AccessToken' => $accessToken,
            ]);
    }

    public function changePassWord(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string|min:6',
            'new_password' => 'required|string|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors()->toJson(), 400);
        }
        $userId = auth()->user()->id;

        $user = User::where('id', $userId)->update(
            ['password' => bcrypt($request->new_password)]
        );

        return response()->json([
            'message' => 'User successfully changed password',
            'user' => $user,
        ], 201);
    }

    private function createRefreshToken()
    {

        try {

            $refreshTTL = config('jwt.refresh_ttl');
            $exp = now()->addMinutes($refreshTTL)->timestamp;
            $uid = auth()->user()->user_id;
            $refreshToken = JWTAuth::getJWTProvider()->encode([
                'sub' => $uid,
                'data' => time() . (string) rand(),
                'exp' => $exp,
                'type' => 'refresh'
            ]);

            RefreshToken::create([
                'refresh_token' => $refreshToken,
                'expired' => Carbon::createFromTimestamp($exp)->format('Y-m-d H:i:s'),
                'user_id' => $uid
            ]);

            return $refreshToken;

        } catch (Exception $exception) {
            return $this->errorResponse($exception->getMessage(), 404);
        } catch (QueryException $exception) {
            return $this->errorResponse($exception->getMessage(), 500);
        }
    }
}
