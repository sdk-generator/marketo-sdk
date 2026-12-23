<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailVariableResponse, UpdateVariableRequest};
use \MarketoSDK\Path\IdNamePath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailVariableNameJsonApi extends MarketoSDK
{
    public static function postById(
        IdNamePath $path,
        UpdateVariableRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfEmailVariableResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/variable/{name}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailVariableResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
