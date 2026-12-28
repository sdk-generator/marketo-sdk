<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneFormRequest, ResponseOfLpFormResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\CloneJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneJsonApi extends MarketoSDK
{
    public static function postById(
        CloneJson $path,
        CloneFormRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfLpFormResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
