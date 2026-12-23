<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFolderContentResponse;
use \MarketoSDK\Path\IdPath886f4be7;
use \MarketoSDK\Query\GetFolderContentUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FolderContentJsonApi extends MarketoSDK
{
    public static function getById(
        IdPath886f4be7 $path,
        GetFolderContentUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfFolderContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/folder/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFolderContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
