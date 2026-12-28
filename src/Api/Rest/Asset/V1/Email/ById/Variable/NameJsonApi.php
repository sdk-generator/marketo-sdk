<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Email\ById\Variable;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailVariableResponse, UpdateVariableRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Email\ById\Variable\NameJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NameJsonApi extends MarketoSDK
{
    public static function postById(
        NameJson $path,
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
