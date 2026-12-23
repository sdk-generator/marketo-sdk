<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfFolderResponse, UpdateFolderRequest};
use \MarketoSDK\Path\{IdPath4757c98d, IdPath886f4be7};
use \MarketoSDK\Query\GetFolderByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FolderIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPath886f4be7 $path,
        GetFolderByIdUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfFolderResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/folder/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFolderResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdPath4757c98d $path,
        UpdateFolderRequest $body,
        ?Connector $connector = null,
    ): ResponseOfFolderResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/folder/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfFolderResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
