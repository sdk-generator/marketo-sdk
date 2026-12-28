<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Namedaccounts;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteNamedAccountRequest, ResponseOfNamedAccount};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function post(
        DeleteNamedAccountRequest $body,
        ?Connector $connector = null,
    ): ResponseOfNamedAccount {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/namedaccounts/delete.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfNamedAccount::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
