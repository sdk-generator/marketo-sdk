<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneSnippetRequest, ResponseOfSnippetResponse};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SnippetCloneJsonApi extends MarketoSDK
{
    public static function postById(
        IdPathdb55e3c2 $path,
        CloneSnippetRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfSnippetResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/snippet/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSnippetResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
