<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfStaticList;
use \MarketoSDK\Query\GetListsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ListsJsonApi extends MarketoSDK
{
    public static function get(
        ?GetListsUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfStaticList {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/lists.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfStaticList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
