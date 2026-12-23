<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFolderResponse;
use \MarketoSDK\Query\GetFolderByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FolderByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetFolderByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfFolderResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/folder/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFolderResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
