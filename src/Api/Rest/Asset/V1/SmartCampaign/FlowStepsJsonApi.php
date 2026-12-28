<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignFlowStepActionType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FlowStepsJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignFlowStepActionType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/flowSteps.json',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignFlowStepActionType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
