<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSegmentsResponse;
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetSegmentsForSegmentationUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SegmentationSegmentsJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathdb55e3c2 $path,
        ?GetSegmentsForSegmentationUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSegmentsResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/segmentation/{id}/segments.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSegmentsResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
