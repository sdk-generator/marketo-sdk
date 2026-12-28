<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ReArrangeRequest, ResponseOfIdResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\ReArrangeJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReArrangeJsonApi extends MarketoSDK
{
    public static function postById(
        ReArrangeJson $path,
        ReArrangeRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/reArrange.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
