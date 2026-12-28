<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads\Programs\ByProgramId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ChangeLeadProgramStatusRequest, ResponseOfChangeLeadProgramStatusOutputData};
use \MarketoSDK\Path\Rest\V1\Leads\Programs\ByProgramId\StatusJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusJsonApi extends MarketoSDK
{
    public static function postByProgramId(
        StatusJson $path,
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
