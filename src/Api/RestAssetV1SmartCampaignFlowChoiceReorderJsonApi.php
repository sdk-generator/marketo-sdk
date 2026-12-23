<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\Path\ChoiceIdIdStepIdPath;
use \MarketoSDK\Query\ReorderSmartCampaignFlowStepChoiceUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignFlowChoiceReorderJsonApi extends MarketoSDK
{
    public static function postByIdAndStepIdAndChoiceId(
        ChoiceIdIdStepIdPath $path,
        ReorderSmartCampaignFlowStepChoiceUsingPOSTQuery $query,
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
