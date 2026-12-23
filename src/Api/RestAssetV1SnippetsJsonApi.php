<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateSnippetRequest, ResponseOfSnippetResponse};
use \MarketoSDK\Query\MaxReturnOffsetStatusQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SnippetsJsonApi extends MarketoSDK
{
    public static function get(
        ?MaxReturnOffsetStatusQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSnippetResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/snippets.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSnippetResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateSnippetRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSnippetResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/snippets.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSnippetResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
