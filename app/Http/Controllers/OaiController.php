<?php

namespace App\Http\Controllers;

use App\Http\Requests\OAIGetRecordRequest;
use App\Models\Biblio;
use App\Models\Gmd;
use App\Models\Item;
use Carbon\Carbon;
use DOMDocument;
use Illuminate\Http\Request;
use Phpoaipmh\Endpoint;
use Spatie\ArrayToXml\ArrayToXml;

use SimpleXMLElement;

class OaiController extends Controller
{

    protected $pageSize = 100;
    protected $url = 'https://vido-ts-server-v1.vercel.app/detail.html?BookId=';
    public function __construct() {}

    public function handler(Request $request)
    {

        switch ($request->all()['verb']) {
            case 'Identify':
                return $this->identify($request);
            case 'ListSets':
                return $this->listSets($request);
            case 'ListIdentifiers':
                return $this->listIdentifiers($request);
            case 'ListMetadataFormats':
                return $this->listMetadataFormats($request);
            case 'ListRecords':
                return $this->listRecords($request);
            case 'GetRecord':
                return $this->getRecord($request);
            default:
                return $this->identify($request);
        }
    }

    private function identify(Request $request)
    {

        return $this->responseFormated([
            'Identify' => [
                'repositoryName' => 'Vien Dong Library Management System Repository',
                'baseURL' => $request->fullUrlWithoutQuery(['verb']),
                'protocolVersion' => '2.0',
                'adminEmail' => 'phungit@vido.edu.vn',
                // 'adminEmail' => 'nguyenmanhdung.dev@gmail.com',
                'earliestDatestamp' => '2024-01-01T00:00:00Z',
                'deletedRecord' => 'persistent',
                'granularity' => 'YYYY-MM-DDThh:mm:ssZ',
                'compression' => [
                    'gzip',
                    'deflate'
                ],
                'description' => [
                    'oai-identifier' => [
                        '_attributes' => [
                            'xmlns' => "http://www.openarchives.org/OAI/2.0/oai-identifier",
                            'xsi:schemaLocation' => "http://www.openarchives.org/OAI/2.0/oai-identifier http://www.openarchives.org/OAI/2.0/oai-identifier.xsd"
                        ],
                        'scheme' => 'oai',
                        'repositoryIdentifier' => 'api-thuvien.viendong.edu.vn',
                        'delimiter' => ':',
                        'sampleIdentifier' => 'oai:' . url('/') . ":4241"
                    ],
                    // 'toolkit' => [
                    //     '_attributes' => [
                    //         'xmlns' => "http://oai.dlib.vt.edu/OAI/metadata/toolkit",
                    //         'xsi:schemaLocation' => "http://oai.dlib.vt.edu/OAI/metadata/toolkit http://oai.dlib.vt.edu/OAI/metadata/toolkit.xsd"
                    //     ],
                    //     'title' => 'Open Journal Systems',
                    //     'author' => [
                    //         'name' => 'Public Knowledge Project',
                    //         'email' => 'pkp.contact@gmail.com'
                    //     ],
                    //     'version' => '3.4.0.7',
                    //     'URL' => 'https://pkp.sfu.ca/ojs/'
                    // ]
                ]
            ],
        ], ['verb' => 'Identify']);
    }

    private function listMetadataFormats(Request $request)
    {
        return $this->responseFormated([
            'ListMetadataFormats' => ['metadataFormat' => [
                'metadataPrefix' => 'oai_dc',
                'schema' => 'http://www.openarchives.org/OAI/2.0/oai_dc.xsd',
                'metadataNamespace' => 'http://www.openarchives.org/OAI/2.0/oai_dc/'
            ]]
        ], [
            'verb' => 'ListMetadataFormats',
        ]);
    }

    private function listSets(Request $request)
    {
        // $gmd = Gmd::get();

        // $sets = [];

        // foreach ($gmd as $set) {
        //     $sets[] = [
        //         'setSpec' => $set->gmd_code,
        //         'setName' => $set->gmd_name,
        //         'description' => $set->gmd_code . ' - ' . $set->gmd_name

        //     ];
        // }

        $sets = [
            'set' => [
                'setSpec' => 'open_access',
                'setName' => 'Open Access',
                'description' => 'Open Access'
            ]
        ];

        return $this->responseFormated([
            // 'error' => [
            //     '_attributes' => [
            //         'code' => 'noSetHierarchy'
            //     ],
            //     '_value' => 'This repository does not support sets'
            // ],
            'ListSets' => $sets
        ], ['verb' => 'ListSets']);
    }

    private function listIdentifiers(Request $request)
    {
        $input = $request->all();
        $items = Biblio::with('gmd')->get();

        $records = ['header' => []];

        foreach ($items as $item) {
            $record = [

                'identifier' => 'oai:' . url('/') . ":" . $item->biblio_id,
                'datestamp' => Carbon::parse($item->last_update)->format('Y-m-d\TH:i:s\Z'),
                'setSpec' => 'open_access',

            ];

            $records['header'][] = $record;
        }


        if (count($records) == 0) {
            return $this->responseFormated(['error' => [
                '_attributes' => [
                    'code' => 'noRecordsMatch'
                ],
                '_value' => 'No matching data in this repository'
            ]], [
                'verb' => 'ListIdentifiers',
            ]);
        }

        $response = [
            'ListIdentifiers' => $records
        ];

        // return $response;


        return $this->responseFormated($response, [
            'verb' => 'ListIdentifiers'
        ], true);
    }

    private function listRecords(Request $request)
    {


        $start = null;
        $end = null;
        $items = Biblio::with('authors', 'gmd');

        $totalRecords = $items->count();

        if ($request->has('from')) {
            $start = Carbon::parse($request->all()['from'])->toDateTimeString();
        }
        if ($request->has('until')) {
            $end = Carbon::parse($request->all()['until'])->toDateTimeString();
        }

        if ($start && $end) {
            if ($start == $end) {
                if (Carbon::hasFormat(
                    $request->all()['from'],
                    'Y-m-d\TH:i:s\Z'
                )) {
                    $date = Carbon::parse($request->all()['from'])->toDateTimeString();
                    // dd($date);
                    $items = $items->where('input_date',  '=', $date);
                } else {
                    $eod = Carbon::parse($request->all()['from'])->endOfDay()->toDateTimeString();
                    $items = $items->where('input_date',  '>=', $start)->where('input_date',  '<=', $eod);
                }
            }
        } else if ($start) {
            $items = $items->where('input_date', '>=', $start);
        } else if ($end) {
            $items = $items->where('input_date', '<=', $end);
        }

        $resumptionToken = null;
        $page = 1;

        if ($request->has('resumptionToken')) {
            $resumptionToken = $request->all()['resumptionToken'];
            $page = $resumptionToken ? json_decode(base64_decode($resumptionToken), true)['page'] : 1;
        }

        $cursor = ($page - 1) * $this->pageSize;

        $items = $items->orderBy('input_date', 'desc')->skip($cursor)->take($this->pageSize)->get();
        // dd($items);

        $records = ['record' => []];

        foreach ($items as $item) {
            $record = [
                'header' => [
                    'identifier' => 'oai:' . url('/') . ":" . $item->biblio_id,
                    'datestamp' => Carbon::parse($item->last_update)->format('Y-m-d\TH:i:s\Z'),
                    // 'datestamp' => $item->last_update,
                    'setSpec' => 'open_access'
                ],
                'metadata' => [
                    'oai_dc:dc' => [
                        '_attributes' => [
                            'xmlns:dc' => "http://purl.org/dc/elements/1.1/",
                            // 'xmlns:doc' => 'http://www.lyncode.com/xoai',
                            'xmlns:oai_dc' => "http://www.openarchives.org/OAI/2.0/oai_dc/",
                            'xmlns:xsi' => "http://www.w3.org/2001/XMLSchema-instance",
                            'xsi:schemaLocation' => "http://www.openarchives.org/OAI/2.0/oai_dc/ 
                            http://www.openarchives.org/OAI/2.0/oai_dc.xsd"
                        ],
                        'dc:title' => $item->title,
                        'dc:creator' => $item->authors[0]->author_name ?? 'Không xác định',
                        'dc:publisher' => $item->publisher->publisher_name ?? 'Không xác định',
                        'dc:doc-type' => 'Book',
                        'dc:type' => 'Text',
                        'dc:source' => 'Không xác định',
                        'dc:language' => 'vi',
                        'dc:date' => Carbon::parse($item->publish_year)->format('Y-m-d\TH:i:s\Z') ?? '',
                        'dc:subject' => $item->gmd->gmd_name ?? '',
                        'dc:identifier' => $this->url . $item->biblio_id,
                        // 'dc:rights' => [
                        //     'ADS Terms and Conditions apply to reuse',
                        //     'http://archaeologydataservice.ac.uk/advice/termsOfUseAndAccess',
                        // ],
                        'dc:rights' => 'Copyright (c) Vien Dong College'
                    ]
                ]
            ];

            $records['record'][] = $record;
        }

        $size = count($records['record']);
        if ($size == 0) {
            return $this->responseFormated(['error' => [
                '_attributes' => [
                    'code' => 'noRecordsMatch'
                ],
                '_value' => 'No matching records in this repository'
            ]], [
                'verb' => 'GetRecord',
            ]);
        }
        // $response = [
        //     'ListRecords' => [
        //         ...$records,
        //     ]
        // ];

        // if ($size == $this->pageSize) {
        //     $newResumptionToken = base64_encode(json_encode(['page' => $page + 1]));
        //     $response['ListRecords'] = [
        //         'resumptionToken' =>  [
        //             '_attributes' => [
        //                 'expirationDate' => Carbon::now()->addHours(24)->format(('Y-m-d\TH:i:s\Z')),
        //                 'completeListSize' => $totalRecords,
        //                 'cursor' => $cursor,
        //             ],
        //             '_value' => $newResumptionToken
        //         ]
        //     ];
        // }
        $newResumptionToken = base64_encode(json_encode(['page' => $page + 1]));
        $response = [
            'ListRecords' => [
                ...$records,
                'resumptionToken' =>  [
                    '_attributes' => [
                        'expirationDate' => Carbon::now()->addHours(24)->format(('Y-m-d\TH:i:s\Z')),
                        'completeListSize' => $totalRecords,
                        'cursor' => $cursor,
                    ],
                    '_value' => $newResumptionToken
                ]
            ]
        ];

        // return $response;

        return $this->responseFormated($response, [
            'verb' => 'ListRecords',
        ], true);
    }

    private function getRecord(Request $request)
    {

        $identifier = $request->all()['identifier'];
        $parts = explode(':', $identifier);
        $id = end($parts);
        $item = Biblio::with('gmd')->find($id);

        if (!$item) {
            return $this->responseFormated(['error' => [
                '_attributes' => [
                    'code' => 'idDoesNotExist'
                ],
                '_value' => 'No matching identifier in this repository'
            ]], [
                'verb' => 'GetRecord',
                'identifier' => $identifier
            ]);
        }

        $response = [
            'record' => [
                'header' => [
                    'identifier' => $identifier,
                    'datestamp' => $item ? $item->last_update->format('Y-m-d\TH:i:s\Z') : '',
                    'setSpec' => 'open_access',
                ],
                'metadata' => [
                    'oai_dc:dc' => [
                        '_attributes' => [
                            'xmlns:dc' => "http://purl.org/dc/elements/1.1/",
                            'xmlns:doc' => 'http://www.lyncode.com/xoai',
                            'xmlns:oai_dc' => "http://www.openarchives.org/OAI/2.0/oai_dc/",
                            // 'xmlns:xsi' => "http://www.w3.org/2001/XMLSchema-instance",
                            'xsi:schemaLocation' => "http://www.openarchives.org/OAI/2.0/oai_dc/ http://www.openarchives.org/OAI/2.0/oai_dc.xsd"
                        ],
                        'dc:title' => $item->title ?? '',
                        'dc:creator' => $item->authors[0]->author_name ?? '',
                        'dc:publisher' => $item->publisher->publisher_name ?? '',
                        'dc:date' => $item->publish_year ?? '',
                        'dc:description' => '',
                        'dc:doc-type' => 'Book',
                        'dc:type' => 'Text',
                        'dc:language' => 'vi',
                        'dc:subject' => $item->gmd->gmd_name ?? '',
                        'dc:identifier' => $this->url . $item->biblio_id,

                    ]
                ]
            ]
        ];

        return $this->responseFormated(['GetRecord' => $response], [
            'verb' => 'GetRecord',
            'identifier' => $identifier
        ], true);
    }

    private function responseFormated($data, $requestAttributes, $metadata = false)
    {
        $currentDate =  Carbon::now()->format('Y-m-d\TH:i:s\Z');

        $response = [
            '_attributes' => [
                'xmlns' => "http://www.openarchives.org/OAI/2.0/",
                'xmlns:xsi' => "http://www.w3.org/2001/XMLSchema-instance",
                'xsi:schemaLocation' => "http://www.openarchives.org/OAI/2.0/ http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd",
            ],
            'responseDate' => $currentDate,
            'request' => [
                '_attributes' => [],
                '_value' => url('api/oai')
            ],
            ...$data
        ];

        if ($metadata) {
            $requestAttributes['metadataPrefix'] = 'oai_dc';
        }
        $response['request']['_attributes'] = $requestAttributes;

        $xml = new ArrayToXml($response, 'OAI-PMH', true, 'UTF-8', '1.0', [], true);

        $xml->addProcessingInstruction('xml-stylesheet', 'type="text/xsl" href="' . asset('static/oai2.xsl') . '"');

        // libxml_use_internal_errors(true);
        // $_ = new DOMDocument();
        // $_->load($xml->toXml());
        // dd([
        //     $_->schemaValidate('http://www.openarchives.org/OAI/2.0/OAI-PMH.xsd'),
        //     $xml
        // ]);

        return response($xml->toXml(), 200)->header('Content-Type', 'text/xml');
    }
}
