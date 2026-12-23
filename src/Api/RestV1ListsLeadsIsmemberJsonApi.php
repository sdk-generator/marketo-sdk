<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ListOperationRequest, ResponseOfListOperationOutputData};
use \MarketoSDK\Path\ListIdPath1b11b0b6;
use \MarketoSDK\Query\AreLeadsMemberOfListUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ListsLeadsIsmemberJsonApi extends MarketoSDK
{
    public static function getByListId(
        ListIdPath1b11b0b6 $path,
        ListOperationRequest|null $body = null,
        ?AreLeadsMemberOfListUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfListOperationOutputData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/lists/{listId}/leads/ismember.json',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfListOperationOutputData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
