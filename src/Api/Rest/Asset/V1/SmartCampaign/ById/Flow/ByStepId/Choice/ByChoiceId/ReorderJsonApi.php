<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ByChoiceId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\Path\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ByChoiceId\ReorderJson;
use \MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ByChoiceId\ReorderJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReorderJsonApi extends MarketoSDK
{
    public static function postByIdAndStepIdAndChoiceId(
        ReorderJson $path,
        Post $query,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponseWithFlow {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/choice/{choiceId}/reorder.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponseWithFlow::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
