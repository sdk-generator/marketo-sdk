<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfCampaign;
use \MarketoSDK\Path\CampaignIdPathd32934ed;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1CampaignsCampaignIdJsonApi extends MarketoSDK
{
    public static function get(
        CampaignIdPathd32934ed $path,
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
