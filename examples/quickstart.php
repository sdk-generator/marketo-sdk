<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \GuzzleHttp\Psr7\Response;
use \MarketoSDK\Api\Bulk\V1\Activities\ExportJsonApi;
use \Psr\Http\Message\{RequestInterface, ResponseInterface};
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;

$transport = new class implements Transport {
    public function send(RequestInterface $request, bool $stream = false): ResponseInterface
    {
        return new Response(
            200,
            ['Content-Type' => 'application/json'],
            '{"success":true,"requestId":"example","result":[],"errors":[],"warnings":[]}',
        );
    }
};
$connector = new Connector(
    'https://example.test',
    http_errors: true,
    transport: $transport,
);

$jobs = ExportJsonApi::get(connector: $connector);
echo $jobs->success ? "Sample accepted\n" : "Check the sample errors\n";
