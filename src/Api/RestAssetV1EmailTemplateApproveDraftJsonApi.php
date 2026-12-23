<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateResponse;
use \MarketoSDK\Path\IdPathdb55e3c2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailTemplateApproveDraftJsonApi extends MarketoSDK
{
    public static function postById(
        IdPathdb55e3c2 $path,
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
