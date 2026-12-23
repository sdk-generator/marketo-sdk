<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignRuleType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignRulesJsonApi extends MarketoSDK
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
