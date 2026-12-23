<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSendSampleResponse, SendSampleEmailRequest};
use \MarketoSDK\Path\IdPathf56f89c8;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailSendSampleJsonApi extends MarketoSDK
{
    public static function postById(
        IdPathf56f89c8 $path,
        SendSampleEmailRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSendSampleResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/sendSample.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSendSampleResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
