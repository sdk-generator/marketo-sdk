<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailVariableResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\VariablesJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariablesJsonApi extends MarketoSDK
{
    public static function getById(
        VariablesJson $path,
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
