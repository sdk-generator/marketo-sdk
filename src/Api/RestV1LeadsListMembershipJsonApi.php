<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLists;
use \MarketoSDK\Query\GetListMembershipUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1LeadsListMembershipJsonApi extends MarketoSDK
{
    public static function getByLeadId(
        int $leadId,
        ?GetListMembershipUsingGETQuery $query = null,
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
