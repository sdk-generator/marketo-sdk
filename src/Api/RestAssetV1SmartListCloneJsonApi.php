<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneSmartListRequest, ResponseOfSmartListResponse};
use \MarketoSDK\Path\IdPath4bd2fdad;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartListCloneJsonApi extends MarketoSDK
{
    public static function postById(
        IdPath4bd2fdad $path,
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
