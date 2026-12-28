<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailContentResponse, ResponseOfIdResponse, UpdateEmailComponentDataRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\ContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\Email\ById\ContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentJsonApi extends MarketoSDK
{
    public static function getById(
        ContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentJson $path,
        UpdateEmailComponentDataRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
