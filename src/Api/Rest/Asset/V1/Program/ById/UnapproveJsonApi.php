<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Program\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Program\ById\UnapproveJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UnapproveJsonApi extends MarketoSDK
{
    public static function postById(
        UnapproveJson $path,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/program/{id}/unapprove.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
