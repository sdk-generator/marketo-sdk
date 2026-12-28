<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Snippet\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfIdResponse, ResponseOfSnippetContentResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Snippet\ById\ContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\Snippet\ById\ContentJson\{Get, Post};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentJsonApi extends MarketoSDK
{
    public static function getById(
        ContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSnippetContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/snippet/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSnippetContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentJson $path,
        Post $query,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/snippet/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
