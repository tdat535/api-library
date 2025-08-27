<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class CheckJwt
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        try {

            // $token = JWTAuth::getToken();
            // $payload = JWTAuth::getPayload($token);

            // if ($payload['type'] === 'refresh') {
            //     return $this->errorResponse('Only acccess token can be used', 401);
            // }

            JWTAuth::parseToken()->authenticate();

        } catch (TokenExpiredException $e) {
            return $this->errorResponse('Token expired', 401);
        } catch (TokenInvalidException $e) {
            return $this->errorResponse('Token invalid', 401);
        } catch (JWTException $e) {
            return $this->errorResponse('Token absent', 401);
        } catch (TokenBlacklistedException $e) {
            return $this->errorResponse($e->getMessage(), 401);
        }

        return $next($request);
    }

    private function errorResponse(string $message, int $errorCode)
    {
        return response()->json([
            'IsSuccess' => false,
            'Status' => $errorCode,
            'message' => $message,
        ], $errorCode);
    }
}
