<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Lists\ByListId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ListOperationRequest, ResponseOfLead, ResponseOfListOperationOutputData};
use \MarketoSDK\Path\Rest\V1\Lists\ByListId\LeadsJson;
use \MarketoSDK\Query\Rest\V1\Lists\ByListId\LeadsJson\{Delete, Get, Post};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LeadsJsonApi extends MarketoSDK
{
    public static function deleteByListId(
        LeadsJson $path,
        Delete $query,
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
        LeadsJson $path,
        ?Get $query = null,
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
        LeadsJson $path,
        ListOperationRequest|null $body = null,
        ?Post $query = null,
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
