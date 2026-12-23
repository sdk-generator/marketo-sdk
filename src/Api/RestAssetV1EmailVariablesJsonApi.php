<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailVariableResponse;
use \MarketoSDK\Path\IdPathdb55e3c2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailVariablesJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathdb55e3c2 $path,
        ?Connector $connector = null,
    ): ResponseOfEmailVariableResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/variables.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfEmailVariableResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
