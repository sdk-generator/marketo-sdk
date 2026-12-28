<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfCampaign;
use \MarketoSDK\Query\Rest\V1\CampaignsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CampaignsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfCampaign {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/campaigns.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfCampaign::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
