<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Program\ByProgramId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListResponseWithRules;
use \MarketoSDK\Query\Rest\Asset\V1\Program\ByProgramId\SmartListJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SmartListJsonApi extends MarketoSDK
{
    public static function getByProgramId(
        int $programId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponseWithRules {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/program/{programId}/smartList.json',
            path: new UriParams(['programId' => $programId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartListResponseWithRules::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
