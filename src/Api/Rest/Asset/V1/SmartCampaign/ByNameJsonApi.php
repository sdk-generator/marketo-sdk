<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignResponseWithFlow;
use \MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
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
