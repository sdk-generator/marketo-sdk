<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLpFormRequest, ResponseOfLpFormResponse};
use \MarketoSDK\Query\Rest\Asset\V1\FormsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FormsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLpFormResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/forms.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpFormResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateLpFormRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpFormResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/forms.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
