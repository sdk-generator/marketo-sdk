<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{
    ResponseOfGetEmailFullContentResponse, ResponseOfUpdateEmailFullContentResponse, UpdateEmailFullContentRequest
};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\FullContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\Email\ById\FullContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FullContentJsonApi extends MarketoSDK
{
    public static function getById(
        FullContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfGetEmailFullContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/fullContent.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfGetEmailFullContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        FullContentJson $path,
        UpdateEmailFullContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfUpdateEmailFullContentResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/fullContent.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfUpdateEmailFullContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
