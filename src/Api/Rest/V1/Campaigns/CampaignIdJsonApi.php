<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Campaigns;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfCampaign;
use \MarketoSDK\Path\Rest\V1\Campaigns\CampaignIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CampaignIdJsonApi extends MarketoSDK
{
    public static function get(
        CampaignIdJson $path,
        ?Connector $connector = null,
    ): ResponseOfCampaign {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/campaigns/{campaignId}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfCampaign::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
