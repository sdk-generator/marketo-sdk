<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ChangeLeadProgramStatusRequest, ResponseOfChangeLeadProgramStatusOutputData};
use \MarketoSDK\Path\ProgramIdPath547d727f;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1LeadsProgramsStatusJsonApi extends MarketoSDK
{
    public static function postByProgramId(
        ProgramIdPath547d727f $path,
        ChangeLeadProgramStatusRequest $body,
        ?Connector $connector = null,
    ): ResponseOfChangeLeadProgramStatusOutputData {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads/programs/{programId}/status.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfChangeLeadProgramStatusOutputData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
