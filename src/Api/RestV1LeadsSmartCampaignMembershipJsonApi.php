<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaigns;
use \MarketoSDK\Query\GetSmartCampaignMembershipUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1LeadsSmartCampaignMembershipJsonApi extends MarketoSDK
{
    public static function getByLeadId(
        int $leadId,
        ?GetSmartCampaignMembershipUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaigns {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/{leadId}/smartCampaignMembership.json',
            path: new UriParams(['leadId' => $leadId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartCampaigns::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
