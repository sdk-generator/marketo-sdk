<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Campaigns\ByCampaignId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfCampaign, TriggerCampaignRequest};
use \MarketoSDK\Path\Rest\V1\Campaigns\ByCampaignId\TriggerJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TriggerJsonApi extends MarketoSDK
{
    public static function postByCampaignId(
        TriggerJson $path,
        TriggerCampaignRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfCampaign {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/campaigns/{campaignId}/trigger.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCampaign::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
