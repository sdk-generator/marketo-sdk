<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\DTOs\Rest\Asset\V1\SmartCampaign\ById\FlowsJson\Post;
use \MarketoSDK\Path\Rest\Asset\V1\SmartCampaign\ById\FlowsJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FlowsJsonApi extends MarketoSDK
{
    public static function postById(
        FlowsJson $path,
        Post $body,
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
