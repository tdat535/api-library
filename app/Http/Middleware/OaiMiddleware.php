<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\ArrayToXml\ArrayToXml;

class OaiMiddleware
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
        if (!$request->has('verb')) {
            return $this->respondWithOaiError('badVerb', 'Illegal OAI verb');
        }

        $verb = $request->all()['verb'];


        if (!$verb) {
            return $this->respondWithOaiError('badArgument', 'Illegal OAI verb.');
        }

        $supportedVerbs = ['Identify', 'ListRecords', 'GetRecord', 'ListIdentifiers', 'ListMetadataFormats', 'ListSets'];

        if (!in_array($verb, $supportedVerbs)) {
            return $this->respondWithOaiError('badVerb', 'The verb provided is invalid or not supported.');
        }

        // if ($request->has('set'))
        //     return $this->respondWithOaiError('noSetHierarchy', 'The repository does not support sets.');


        if ($request->has('resumptionToken')) {
            $resumptionToken = $request->all()['resumptionToken'];
            $_resumptionToken = json_decode(base64_decode($resumptionToken), true);

            if (is_array($_resumptionToken) != true || !array_key_exists('page', $_resumptionToken) != true) {
                if (is_array($_resumptionToken) != true) {
                    return $this->respondWithOaiError('badResumptionToken', 'The ResumptionToken is not arrray.');
                } else if (array_key_exists('page', $_resumptionToken) != true) {
                    return $this->respondWithOaiError('badResumptionToken', 'The ResumptionToken dont have page.');
                }
                // return $this->respondWithOaiError('badResumptionToken', 'The ResumptionToken invalid.');
            }
        }

        $from = null;
        $until = null;
        $format1 = 'Y-m-d\TH:i:s\Z';
        $format2 = 'Y-m-d';


        if ($request->has('from')) {
            $from = $request->all()['from'];
            $isValidDate1 = Carbon::hasFormat($from, $format1);
            $isValidDate2 = Carbon::hasFormat($from, $format2);

            if (!$isValidDate1 && !$isValidDate2) {
                return $this->respondWithOaiError('badArgument', 'The date invalid.');
            }
        }

        if ($request->has('until')) {
            $until = $request->all()['until'];
            $isValidDate = Carbon::hasFormat($until, $format1);
            $isValidDate2 = Carbon::hasFormat($until, $format2);
            if (!$isValidDate && !$isValidDate2) {
                return $this->respondWithOaiError('badArgument', 'The date invalid.');
            }
        }

        if ($from && $until) {
            $fromFormated1 = Carbon::hasFormat($from, $format1);
            $untilFormated1 = Carbon::hasFormat($until, $format1);

            $fromFormated2 = Carbon::hasFormat($from, $format2);
            $untilFormated2 = Carbon::hasFormat($until, $format2);
            if ($fromFormated1 != $untilFormated1 || $fromFormated2 != $untilFormated2) {
                return $this->respondWithOaiError('badArgument', 'until and from parameters must be of the same granularity.');
            }
        }

        // if ($request->has('from')) {
        //     $from = $request->all()['from'];
        //     $from1 = Carbon::hasFormat($from, 'Y-m-d\TH:i:s\Z');
        //     $from2 = Carbon::hasFormat($from, 'Y-m-d');

        //     if (!$from1) {
        //         return $this->respondWithOaiError('badArgument', 'The date invalid.');
        //     }
        // }

        // if ($request->has('until')) {
        //     $until = $request->all()['until'];
        //     $until1 = Carbon::hasFormat($until, 'Y-m-d\TH:i:s\Z');
        //     $until2 = Carbon::hasFormat($until, 'Y-m-d');
        //     $specifiedDate = Carbon::parse('2024-01-01T00:00:00Z');

        //     if (!$until1) {
        //         return $this->respondWithOaiError('badArgument', 'The date invalid.');
        //     }

        //     if (Carbon::parse($until)->lessThan($specifiedDate)) {
        //         return $this->respondWithOaiError('noRecordsMatch', 'The date invalid.');
        //     }
        // }

        // if ($request->has('from') && $request->has('until')) {
        //     $from = $request->all()['from'];
        //     $from1 = Carbon::hasFormat($from, 'Y-m-d\TH:i:s\Z');
        //     $from2 = Carbon::hasFormat($from, 'Y-m-d');

        //     $until = $request->all()['until'];
        //     $until1 = Carbon::hasFormat($until, 'Y-m-d\TH:i:s\Z');
        //     $until2 = Carbon::hasFormat($until, 'Y-m-d');

        //     // if (!$from1 && !$from2 && !$until1 && !$until2) {
        //     //     return $this->respondWithOaiError('badArgument', 'The date invalid.');
        //     // }

        //     if (!$from1 && !$until1) {
        //         return $this->respondWithOaiError('badArgument', 'The date invalid.');
        //     }


        //     // if (!$from2 && !$until2) {
        //     //     return $this->respondWithOaiError('badArgument', 'The date invalid.');
        //     // }
        // }

        if ($verb === 'GetRecord') {
            if (!$request->has('identifier'))
                return $this->respondWithOaiError('badArgument', 'The identifier parameter is missing.');
            if (!$request->has('metadataPrefix'))
                return $this->respondWithOaiError('badArgument', 'The metadataPrefix parameter is missing.');
            if ($request->all()['metadataPrefix'] != 'oai_dc')
                return $this->respondWithOaiError('cannotDisseminateFormat', 'The metadataPrefix invalid.');
        } else if ($verb === 'ListIdentifiers') {
            if (!$request->has('metadataPrefix'))
                return $this->respondWithOaiError('badArgument', 'The metadataPrefix parameter is missing.');
            if ($request->all()['metadataPrefix'] != 'oai_dc')
                return $this->respondWithOaiError('cannotDisseminateFormat', 'The metadataPrefix invalid.');

            if ($request->has('from')) {
                $date = $request->all()['from'];
                $isValid = Carbon::hasFormat($date, 'Y-m-d\TH:i:s\Z') ?? Carbon::hasFormat($date, 'Y-m-d');
                if (!$isValid) {
                    return $this->respondWithOaiError('badArgument', 'The date invalid.');
                }
            }
            if ($request->has('until')) {
                $date = $request->all()['until'];
                // dd($request->all()['until']);
                if (!Carbon::hasFormat($date, 'Y-m-d\TH:i:s\Z')) {
                    return $this->respondWithOaiError('badArgument', 'The date invalid.');
                }
            }
        } else if ($verb === 'ListRecords') {
            if (!$request->has('metadataPrefix')) {
                if (!$request->has('resumptionToken')) {
                    return $this->respondWithOaiError('badArgument', 'The metadataPrefix parameter is missing.');
                }
            }
            if ($request->has('metadataPrefix') && $request->all()['metadataPrefix'] != 'oai_dc')
                return $this->respondWithOaiError('cannotDisseminateFormat', 'The metadataPrefix invalid.');

            if ($request->has('from')) {
                $date = $request->all()['from'];
                $isValid1 = Carbon::hasFormat($date, 'Y-m-d\TH:i:s\Z');
                $isValid2 = Carbon::hasFormat($date, 'Y-m-d');
                if (!$isValid1 && !$isValid2) {
                    return $this->respondWithOaiError('badArgument', 'The date invalid.');
                }
            }
            if ($request->has('until')) {
                $date = $request->all()['until'];
                $isValid1 = Carbon::hasFormat($date, 'Y-m-d\TH:i:s\Z');
                $isValid2 = Carbon::hasFormat($date, 'Y-m-d');
                if (!$isValid1 && !$isValid2) {
                    return $this->respondWithOaiError('badArgument', 'The date invalid.');
                }
            }
        }

        return $next($request);
    }

    protected function respondWithOaiError($code, $message)
    {
        $responseDate =  Carbon::now()->format('Y-m-d\TH:i:s\Z');
        $req = url('/api/oai');
        $verb = request()->query('verb') ?? 'junk';

        // $errorResponse = <<<XML
        //     <OAI-PMH 
        //         xmlns="http://www.openarchives.org/OAI/2.0/" 
        //         xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        //         xsi:schemaLocation="http://www.openarchives.org/OAI/2.0/
        //         http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd"
        //     >
        //         <responseDate>$responseDate</responseDate>
        //         <request verb="$verb">$req</request>
        //         <error code="$code">$message</error>
        //     </OAI-PMH>
        //     XML;
        $errorResponse = [
            '_attributes' => [
                'xmlns' => "http://www.openarchives.org/OAI/2.0/",
                'xmlns:xsi' => "http://www.w3.org/2001/XMLSchema-instance",
                'xsi:schemaLocation' => "http://www.openarchives.org/OAI/2.0/ http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd"
            ],
            'responseDate' => $responseDate,
            'request' => [
                '_value' => $req
            ],
            'error' => [
                '_attributes' => [
                    'code' => $code
                ],
                '_value' => $message
            ]
        ];

        $xml = new ArrayToXml($errorResponse, 'OAI-PMH', true, 'UTF-8');
        $xml->addProcessingInstruction('xml-stylesheet', 'type="text/xsl" href="' . asset('static/oai2.xsl') . '"');
        return response($xml->toXml(), 200)->header('Content-Type', 'text/xml');
    }
}
