<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseWithoutResult;
use \MarketoSDK\Query\AssociateLeadUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1LeadsAssociateJsonApi extends MarketoSDK
{
    public static function postByLeadId(
        int $leadId,
        AssociateLeadUsingPOSTQuery $query,
        ?Connector $connector = null,
    ): ResponseWithoutResult {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads/{leadId}/associate.json',
            path: new UriParams(['leadId' => $leadId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseWithoutResult::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
