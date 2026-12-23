<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfPrograms;
use \MarketoSDK\Query\GetProgramMembershipUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1LeadsProgramMembershipJsonApi extends MarketoSDK
{
    public static function getByLeadId(
        int $leadId,
        ?GetProgramMembershipUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfPrograms {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/{leadId}/programMembership.json',
            path: new UriParams(['leadId' => $leadId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfPrograms::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
