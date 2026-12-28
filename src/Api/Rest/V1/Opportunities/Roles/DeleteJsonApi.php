<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Opportunities\Roles;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteCustomObjectRequest, ResponseOfCustomObject};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function post(
        DeleteCustomObjectRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfCustomObject {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/opportunities/roles/delete.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
