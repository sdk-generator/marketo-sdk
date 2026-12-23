<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateUsedByResponse;
use \MarketoSDK\Path\IdPath25597cc8;
use \MarketoSDK\Query\MaxReturnOffsetQueryfd1d1da7;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailTemplatesUsedByJsonApi extends MarketoSDK
{
    public static function getById(
        IdPath25597cc8 $path,
        ?MaxReturnOffsetQueryfd1d1da7 $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateUsedByResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emailTemplates/{id}/usedBy.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateUsedByResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
