<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateSmartCampaignRequest, ResponseOfSmartCampaignResponse};
use \MarketoSDK\Query\Rest\Asset\V1\SmartCampaignsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SmartCampaignsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaigns.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateSmartCampaignRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartCampaigns.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
