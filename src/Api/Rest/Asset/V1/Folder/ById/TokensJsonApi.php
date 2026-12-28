<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Folder\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateTokenRequest, ResponseOfTokenResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Folder\ById\TokensJson;
use \MarketoSDK\Query\Rest\Asset\V1\Folder\ById\TokensJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TokensJsonApi extends MarketoSDK
{
    public static function getById(
        TokensJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfTokenResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/folder/{id}/tokens.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        TokensJson $path,
        CreateTokenRequest $body,
        ?Connector $connector = null,
    ): ResponseOfTokenResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/folder/{id}/tokens.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfTokenResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
