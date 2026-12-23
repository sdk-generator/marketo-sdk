<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteProgramMemberRequest, ResponseOfProgramMemberDelete};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1ProgramsMembersDeleteJsonApi extends MarketoSDK
{
    public static function postByProgramId(
        int $programId,
        DeleteProgramMemberRequest $body,
        ?Connector $connector = null,
    ): ResponseOfProgramMemberDelete {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/programs/{programId}/members/delete.json',
            path: new UriParams(['programId' => $programId]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfProgramMemberDelete::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
