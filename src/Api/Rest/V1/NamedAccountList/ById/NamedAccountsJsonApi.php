<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\NamedAccountList\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddNamedAccountListMemberRequest, ResponseOfNamedAccount};
use \MarketoSDK\Query\Rest\V1\NamedAccountList\ById\NamedAccountsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NamedAccountsJsonApi extends MarketoSDK
{
    public static function getById(
        string $id,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfNamedAccount {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/namedAccountList/{id}/namedAccounts.json',
            path: new UriParams(['id' => $id]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfNamedAccount::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        string $id,
        AddNamedAccountListMemberRequest $body,
        ?Connector $connector = null,
    ): ResponseOfNamedAccount {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/namedAccountList/{id}/namedAccounts.json',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfNamedAccount::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
