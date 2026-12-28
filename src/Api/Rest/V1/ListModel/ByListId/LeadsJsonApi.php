<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\ListModel\ByListId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadByListId;
use \MarketoSDK\Path\Rest\V1\ListModel\ByListId\LeadsJson;
use \MarketoSDK\Query\Rest\V1\ListModel\ByListId\LeadsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LeadsJsonApi extends MarketoSDK
{
    public static function getByListId(
        LeadsJson $path,
        ?Get $query = null,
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
