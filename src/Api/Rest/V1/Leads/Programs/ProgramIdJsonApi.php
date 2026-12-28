<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads\Programs;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLead;
use \MarketoSDK\Path\Rest\V1\Leads\Programs\ProgramIdJson;
use \MarketoSDK\Query\Rest\V1\Leads\Programs\ProgramIdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProgramIdJsonApi extends MarketoSDK
{
    public static function get(
        ProgramIdJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/programs/{programId}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
