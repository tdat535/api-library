<?php
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
  public function sendSMS($phoneNumber, $message)
  {

    try {
      $client = new Client();
      $response = $client->post("https://ams.tinnhanthuonghieu.vn:8998/bulkapi?wsdl", [
        'headers' => [
          'Content-Type' => 'text/xml',
          'Accept' => 'text/xml',
        ],
        'body' => $this->getXML($phoneNumber, $message),
      ]);

      return Log::channel('sms')->info('Send SMS', [
        'PhoenNumber' => $phoneNumber,
        'Message' => $message,
        'Response' => $response->getBody()->getContents()
      ]);

    } catch (\GuzzleHttp\Exception\RequestException $e) {
      return Log::channel('sms')->error('Send SMS', [
        'PhoenNumber' => $phoneNumber,
        'Message' => $message,
        'Response' => $e->getMessage()
      ]);
    }
  }

  private function getXML($phoneNumber, $message)
  {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' .
      '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:impl="http://impl.bulkSms.ws/">' .
      '<soapenv:Header/>' .
      '<soapenv:Body>' .
      '<impl:wsCpMt>' .
      '<User>smsbrand_viendong</User>' .
      '<Password>Viendong#12</Password>' .
      '<CPCode>CDVIENDONG</CPCode>' .
      '<RequestID>1</RequestID>' .
      '<UserID>' . $phoneNumber . '</UserID>' .
      '<ReceiverID>' . $phoneNumber . '</ReceiverID>' .
      '<ServiceID>CDVienDong</ServiceID>' .
      '<CommandCode>bulksms</CommandCode>' .
      '<Content>' . $message . '</Content>' .
      '<ContentType>0</ContentType>' .
      '</impl:wsCpMt>' .
      '</soapenv:Body>' .
      '</soapenv:Envelope>';

    return $xml;
  }

}