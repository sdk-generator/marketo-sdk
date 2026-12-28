<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById\Content\ByModuleId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailModuleResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\Content\ByModuleId\DuplicateJson;
use \MarketoSDK\Query\Rest\Asset\V1\Email\ById\Content\ByModuleId\DuplicateJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DuplicateJsonApi extends MarketoSDK
{
    public static function postByIdAndModuleId(
        DuplicateJson $path,
        Post $query,
        ?Connector $connector = null,
    ): ResponseOfEmailModuleResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content/{moduleId}/duplicate.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailModuleResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
