<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfNamedAccountList, SyncNamedAccountListRequest};
use \MarketoSDK\Query\GetNamedAccountListsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1NamedAccountListsJsonApi extends MarketoSDK
{
    public static function get(
        GetNamedAccountListsUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfNamedAccountList {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/namedAccountLists.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfNamedAccountList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncNamedAccountListRequest $body,
        ?Connector $connector = null,
    ): ResponseOfNamedAccountList {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/namedAccountLists.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfNamedAccountList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
