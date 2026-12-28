<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById\Content\ByModuleId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailModuleResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\Content\ByModuleId\DeleteJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postByIdAndModuleId(
        DeleteJson $path,
        ?Connector $connector = null,
    ): ResponseOfEmailModuleResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/content/{moduleId}/delete.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfEmailModuleResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
