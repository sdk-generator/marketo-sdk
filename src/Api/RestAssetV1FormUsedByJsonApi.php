<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFormUsedByResponse;
use \MarketoSDK\Path\IdPath1de7d658;
use \MarketoSDK\Query\GetFormUsedByUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormUsedByJsonApi extends MarketoSDK
{
    public static function getById(
        IdPath1de7d658 $path,
        ?GetFormUsedByUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfFormUsedByResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/{id}/usedBy.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFormUsedByResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
