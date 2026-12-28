<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneEmailTemplateRequest, ResponseOfEmailTemplateResponse};
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplate\ById\CloneJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneJsonApi extends MarketoSDK
{
    public static function postById(
        CloneJson $path,
        CloneEmailTemplateRequest $body,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emailTemplate/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
