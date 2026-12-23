<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSnippetResponse, UpdateSnippetRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetSnippetByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SnippetIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPathdb55e3c2 $path,
        ?GetSnippetByIdUsingGETQuery $query = null,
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
        IdPathdb55e3c2 $path,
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
