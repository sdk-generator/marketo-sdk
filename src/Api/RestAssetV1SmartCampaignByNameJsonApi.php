<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\Query\GetSmartCampaignByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetSmartCampaignByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignResponseWithFlow {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignResponseWithFlow::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
