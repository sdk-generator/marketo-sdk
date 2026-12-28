<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\Path\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\RemoveJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RemoveJsonApi extends MarketoSDK
{
    public static function postByIdAndStepId(
        RemoveJson $path,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponseWithFlow {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/remove.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponseWithFlow::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
