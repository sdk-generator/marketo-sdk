<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignFlowStepType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FlowStepTypesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignFlowStepType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/flowStepTypes.json',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignFlowStepType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
