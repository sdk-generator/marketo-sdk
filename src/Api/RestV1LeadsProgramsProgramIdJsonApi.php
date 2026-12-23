<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLead;
use \MarketoSDK\Path\ProgramIdPathd692e10b;
use \MarketoSDK\Query\GetLeadsByProgramIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1LeadsProgramsProgramIdJsonApi extends MarketoSDK
{
    public static function get(
        ProgramIdPathd692e10b $path,
        ?GetLeadsByProgramIdUsingGETQuery $query = null,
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
