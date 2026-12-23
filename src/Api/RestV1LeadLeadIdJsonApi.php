<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLead;
use \MarketoSDK\Query\GetLeadByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1LeadLeadIdJsonApi extends MarketoSDK
{
    public static function get(
        int $leadId,
        ?GetLeadByIdUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/lead/{leadId}.json',
            path: new UriParams(['leadId' => $leadId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
