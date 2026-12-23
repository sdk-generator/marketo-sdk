<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{
    ResponseOfSmartCampaignResponse, ResponseOfSmartCampaignResponseWithFlow, UpdateSmartCampaignRequest
};
use \MarketoSDK\Path\IdPath61b1d435;
use \MarketoSDK\Query\GetSmartCampaignByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPath61b1d435 $path,
        ?GetSmartCampaignByIdUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponseWithFlow {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponseWithFlow::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdPath61b1d435 $path,
        UpdateSmartCampaignRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaign/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
