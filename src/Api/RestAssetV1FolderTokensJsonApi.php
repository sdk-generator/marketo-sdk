<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateTokenRequest, ResponseOfTokenResponse};
use \MarketoSDK\Path\{IdPath08959b47, IdPathdb55e3c2};
use \MarketoSDK\Query\GetTokensByFolderIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FolderTokensJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathdb55e3c2 $path,
        ?GetTokensByFolderIdUsingGETQuery $query = null,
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
        IdPath08959b47 $path,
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
