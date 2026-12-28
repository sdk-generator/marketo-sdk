<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartCampaign\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListResponseWithRules;
use \MarketoSDK\Query\Rest\Asset\V1\SmartCampaign\ById\SmartListJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SmartListJsonApi extends MarketoSDK
{
    public static function getById(
        int $id,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponseWithRules {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/{id}/smartList.json',
            path: new UriParams(['id' => $id]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartListResponseWithRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
