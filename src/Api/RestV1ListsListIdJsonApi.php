<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfStaticList;
use \MarketoSDK\Path\ListIdPath6d3f5ac7;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ListsListIdJsonApi extends MarketoSDK
{
    public static function get(
        ListIdPath6d3f5ac7 $path,
        ?Connector $connector = null,
    ): ResponseOfStaticList {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/lists/{listId}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfStaticList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
