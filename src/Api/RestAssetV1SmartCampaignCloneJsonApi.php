<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneSmartCampaignRequest, ResponseOfSmartCampaignResponse};
use \MarketoSDK\Path\IdPatha367d127;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignCloneJsonApi extends MarketoSDK
{
    public static function postById(
        IdPatha367d127 $path,
        CloneSmartCampaignRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaign/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
