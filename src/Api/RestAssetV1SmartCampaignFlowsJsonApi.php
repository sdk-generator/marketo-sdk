<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTO\{AddSmartCampaignFlowStepUsingPOSTBody, ResponseOfSmartCampaignResponseWithFlow};
use \MarketoSDK\Path\IdPatha367d127;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignFlowsJsonApi extends MarketoSDK
{
    public static function postById(
        IdPatha367d127 $path,
        AddSmartCampaignFlowStepUsingPOSTBody $body,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponseWithFlow {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaign/{id}/flows.json',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponseWithFlow::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
