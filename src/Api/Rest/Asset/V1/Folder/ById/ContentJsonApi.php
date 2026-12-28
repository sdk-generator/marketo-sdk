<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Folder\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFolderContentResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Folder\ById\ContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\Folder\ById\ContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentJsonApi extends MarketoSDK
{
    public static function getById(
        ContentJson $path,
        Get $query,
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
