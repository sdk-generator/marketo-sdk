<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Folder;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfFolderResponse, UpdateFolderRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Folder\IdJson;
use \MarketoSDK\Query\Rest\Asset\V1\Folder\IdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
        Get $query,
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
        IdJson $path,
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
