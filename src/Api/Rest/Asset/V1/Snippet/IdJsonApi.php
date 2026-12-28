<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Snippet;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSnippetResponse, UpdateSnippetRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Snippet\IdJson;
use \MarketoSDK\Query\Rest\Asset\V1\Snippet\IdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSnippetResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/snippet/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSnippetResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdJson $path,
        UpdateSnippetRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSnippetResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/snippet/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSnippetResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
