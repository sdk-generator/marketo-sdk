<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateResponse;
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplate\ById\UnapproveJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UnapproveJsonApi extends MarketoSDK
{
    public static function postById(
        UnapproveJson $path,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/emailTemplate/{id}/unapprove.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
