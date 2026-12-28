<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateFolderRequest, ResponseOfFolderResponse};
use \MarketoSDK\Query\Rest\Asset\V1\FoldersJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FoldersJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfFolderResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/folders.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFolderResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateFolderRequest $body,
        ?Connector $connector = null,
    ): ResponseOfFolderResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/folders.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfFolderResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
