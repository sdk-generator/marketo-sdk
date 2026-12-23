<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLead, SyncLeadRequest};
use \MarketoSDK\Query\GetLeadsByFilterUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1LeadsJsonApi extends MarketoSDK
{
    public static function get(
        GetLeadsByFilterUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncLeadRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
