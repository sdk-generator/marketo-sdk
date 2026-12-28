<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSendSampleResponse, SendSampleEmailRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\SendSampleJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SendSampleJsonApi extends MarketoSDK
{
    public static function postById(
        SendSampleJson $path,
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
