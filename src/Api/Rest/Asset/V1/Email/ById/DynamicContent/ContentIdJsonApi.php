<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById\DynamicContent;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailDynamicContentResponse, ResponseOfIdResponse, UpdateEmailDynamicContentRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson;
use \MarketoSDK\Query\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentIdJsonApi extends MarketoSDK
{
    public static function getById(
        ContentIdJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailDynamicContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/dynamicContent/{contentId}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailDynamicContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentIdJson $path,
        UpdateEmailDynamicContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/dynamicContent/{contentId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
