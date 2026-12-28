<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateResponse;
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplate\ById\ApproveDraftJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApproveDraftJsonApi extends MarketoSDK
{
    public static function postById(
        ApproveDraftJson $path,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emailTemplate/{id}/approveDraft.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
