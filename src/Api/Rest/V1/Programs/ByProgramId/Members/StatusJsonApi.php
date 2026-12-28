<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Programs\ByProgramId\Members;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfProgramMemberStatus, SyncProgramMemberStatusRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusJsonApi extends MarketoSDK
{
    public static function postByProgramId(
        int $programId,
        SyncProgramMemberStatusRequest $body,
        ?Connector $connector = null,
    ): ResponseOfProgramMemberStatus {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/programs/{programId}/members/status.json',
            path: new UriParams(['programId' => $programId]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfProgramMemberStatus::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
