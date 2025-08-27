<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function successResponse($data)
    {
        return response()->json([
            'IsSuccess' => true,
            'Status' => 200,
            'data' => $data,
        ], 200);
    }

    protected function errorResponse(string $message, int $errorCode)
    {
        return response()->json([
            'IsSuccess' => false,
            'Status' => $errorCode,
            'message' => $message,
        ], $errorCode);
    }

    protected function getFilePath($filename)
    {

        return $filename ? asset('storage/' . $filename) : null;

    }
}
