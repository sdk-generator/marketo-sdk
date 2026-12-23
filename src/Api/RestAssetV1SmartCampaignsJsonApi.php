<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateSmartCampaignRequest, ResponseOfSmartCampaignResponse};
use \MarketoSDK\Query\GetAllSmartCampaignsGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignsJsonApi extends MarketoSDK
{
    public static function get(
        ?GetAllSmartCampaignsGETQuery $query = null,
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
