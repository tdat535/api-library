<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogApiRequests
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
        $response = $next($request);

        if (str_contains($request->url(), 'book')) {
            $this->makeLog('book', $request, $response);
        } else if (str_contains($request->url(), 'auth')) {
            $this->makeLog('auth', $request, $response);
        } else if (str_contains($request->url(), 'loan')) {
            $this->makeLog('loan', $request, $response);
        } else if (str_contains($request->url(), 'member')) {
            $this->makeLog('member', $request, $response);
        } else if (str_contains($request->url(), 'category')) {
            $this->makeLog('category', $request, $response);
        } else if (str_contains($request->url(), 'user')) {
            $this->makeLog('user', $request, $response);
        } else if (str_contains($request->url(), 'location')) {
            $this->makeLog('location', $request, $response);
        } else if (str_contains($request->url(), 'oai')) {
            $this->makeLog('oai', $request, $response);
        }


        return $response;
    }

    private function makeLog($channel, $request, $response)
    {
        Log::channel($channel)->info('API Request', [
            'method' => $request->method(),
            'url' => $request->url(),
            'params' => $request->all(),
            'response' => $response->getContent()
        ]);
    }
}
