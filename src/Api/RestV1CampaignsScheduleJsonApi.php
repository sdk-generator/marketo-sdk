<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfCampaign, ScheduleCampaignRequest};
use \MarketoSDK\Path\CampaignIdPath565c3df2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1CampaignsScheduleJsonApi extends MarketoSDK
{
    public static function postByCampaignId(
        CampaignIdPath565c3df2 $path,
        ScheduleCampaignRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfCampaign {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/campaigns/{campaignId}/schedule.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCampaign::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
