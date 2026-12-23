<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ListOperationRequest, ResponseOfLead, ResponseOfListOperationOutputData};
use \MarketoSDK\Path\{ListIdPath2f418fce, ListIdPath6d3f5ac7, ListIdPathe81c3e9c};
use \MarketoSDK\Query\{
    AddLeadsToListUsingPOSTQuery, BatchSizeFieldsNextPageTokenQuery, RemoveLeadsFromListUsingDELETEQuery
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ListsLeadsJsonApi extends MarketoSDK
{
    public static function deleteByListId(
        ListIdPath2f418fce $path,
        RemoveLeadsFromListUsingDELETEQuery $query,
        ListOperationRequest $body,
        ?Connector $connector = null,
    ): ResponseOfListOperationOutputData {
        return self::call(
            method: Methods::DELETE,
            uri: '/rest/v1/lists/{listId}/leads.json',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfListOperationOutputData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByListId(
        ListIdPath6d3f5ac7 $path,
        ?BatchSizeFieldsNextPageTokenQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/lists/{listId}/leads.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByListId(
        ListIdPathe81c3e9c $path,
        ListOperationRequest|null $body = null,
        ?AddLeadsToListUsingPOSTQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfListOperationOutputData {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/lists/{listId}/leads.json',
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
