<?php
namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Response;

class OaiPmhService
{
    public function errorOAIResponse($message, $code)
    {
    
        $responseDate =  Carbon::now()->format('Y-m-d\TH:i:s\Z');
        $req = url('/api/oai');

        $errorResponse = <<<XML
            <OAI-PMH>
                <responseDate>$responseDate</responseDate>
                <request>$req</request>
                <error code="$code">$message</error>
            </OAI-PMH>
            XML;

        return response($errorResponse, Response::HTTP_BAD_REQUEST)
            ->header('Content-Type', 'application/xml');
    }
}
