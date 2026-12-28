<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Lists;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfStaticList;
use \MarketoSDK\Path\Rest\V1\Lists\ListIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ListIdJsonApi extends MarketoSDK
{
    public static function get(
        ListIdJson $path,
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
