<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignRuleType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RulesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignRuleType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/rules.json',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignRuleType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
