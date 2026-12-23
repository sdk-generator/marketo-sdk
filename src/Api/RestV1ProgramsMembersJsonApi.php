<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfProgramMember, ResponseOfProgramMemberData, SyncProgramMemberDataRequest};
use \MarketoSDK\Query\GetProgramMembersUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1ProgramsMembersJsonApi extends MarketoSDK
{
    public static function getByProgramId(
        int $programId,
        GetProgramMembersUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfProgramMember {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/programs/{programId}/members.json',
            path: new UriParams(['programId' => $programId]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfProgramMember::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByProgramId(
        int $programId,
        SyncProgramMemberDataRequest $body,
        ?Connector $connector = null,
    ): ResponseOfProgramMemberData {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/programs/{programId}/members.json',
            path: new UriParams(['programId' => $programId]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfProgramMemberData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
