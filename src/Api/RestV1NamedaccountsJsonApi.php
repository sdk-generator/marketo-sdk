<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfNamedAccount, SyncNamedAccountRequest};
use \MarketoSDK\Query\GetNamedAccountsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1NamedaccountsJsonApi extends MarketoSDK
{
    public static function get(
        GetNamedAccountsUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfNamedAccount {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/namedaccounts.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfNamedAccount::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncNamedAccountRequest $body,
        ?Connector $connector = null,
    ): ResponseOfNamedAccount {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/namedaccounts.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfNamedAccount::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
