<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartList\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneSmartListRequest, ResponseOfSmartListResponse};
use \MarketoSDK\Path\Rest\Asset\V1\SmartList\ById\CloneJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneJsonApi extends MarketoSDK
{
    public static function postById(
        CloneJson $path,
        CloneSmartListRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartList/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSmartListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
