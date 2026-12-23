<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadByListId;
use \MarketoSDK\Path\ListIdPath6d3f5ac7;
use \MarketoSDK\Query\BatchSizeFieldsNextPageTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ListLeadsJsonApi extends MarketoSDK
{
    public static function getByListId(
        ListIdPath6d3f5ac7 $path,
        ?BatchSizeFieldsNextPageTokenQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLeadByListId {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/list/{listId}/leads.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLeadByListId::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
