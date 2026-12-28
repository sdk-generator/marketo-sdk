<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\Path\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\AddChoiceJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AddChoiceJsonApi extends MarketoSDK
{
    public static function postByIdAndStepId(
        AddChoiceJson $path,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponseWithFlow {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/addChoice.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponseWithFlow::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
