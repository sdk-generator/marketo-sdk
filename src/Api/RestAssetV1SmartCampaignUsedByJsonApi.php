<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartCampaignUsedBy;
use \MarketoSDK\Path\IdPatha367d127;
use \MarketoSDK\Query\GetSmartCampaignUsedByUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartCampaignUsedByJsonApi extends MarketoSDK
{
    public static function getById(
        IdPatha367d127 $path,
        ?GetSmartCampaignUsedByUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartCampaignUsedBy {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartCampaign/{id}/usedBy.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartCampaignUsedBy::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
