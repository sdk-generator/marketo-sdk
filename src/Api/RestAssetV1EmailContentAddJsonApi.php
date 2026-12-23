<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailModuleResponse;
use \MarketoSDK\Path\IdModuleIdPath;
use \MarketoSDK\Query\AddModuleUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailContentAddJsonApi extends MarketoSDK
{
    public static function postByIdAndModuleId(
        IdModuleIdPath $path,
        AddModuleUsingPOSTQuery $query,
        ?Connector $connector = null,
    ): ResponseOfEmailModuleResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content/{moduleId}/add.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailModuleResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
