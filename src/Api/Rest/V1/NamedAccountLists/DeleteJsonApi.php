<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\NamedAccountLists;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteNamedAccountListRequest, ResponseOfNamedAccountList};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function post(
        DeleteNamedAccountListRequest $body,
        ?Connector $connector = null,
    ): ResponseOfNamedAccountList {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/namedAccountLists/delete.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfNamedAccountList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
