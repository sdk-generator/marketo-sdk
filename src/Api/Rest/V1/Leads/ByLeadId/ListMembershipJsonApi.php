<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads\ByLeadId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLists;
use \MarketoSDK\Query\Rest\V1\Leads\ByLeadId\ListMembershipJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ListMembershipJsonApi extends MarketoSDK
{
    public static function getByLeadId(
        int $leadId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLists {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/{leadId}/listMembership.json',
            path: new UriParams(['leadId' => $leadId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLists::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
