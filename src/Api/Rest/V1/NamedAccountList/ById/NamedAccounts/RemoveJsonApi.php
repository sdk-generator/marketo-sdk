<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\NamedAccountList\ById\NamedAccounts;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{RemoveNamedAccountListMemberRequest, ResponseOfNamedAccount};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RemoveJsonApi extends MarketoSDK
{
    public static function postById(
        string $id,
        RemoveNamedAccountListMemberRequest $body,
        ?Connector $connector = null,
    ): ResponseOfNamedAccount {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/namedAccountList/{id}/namedAccounts/remove.json',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfNamedAccount::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
