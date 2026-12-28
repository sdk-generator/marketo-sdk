<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\EmailTemplates\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateUsedByResponse;
use \MarketoSDK\Path\Rest\Asset\V1\EmailTemplates\ById\UsedByJson;
use \MarketoSDK\Query\Rest\Asset\V1\EmailTemplates\ById\UsedByJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UsedByJsonApi extends MarketoSDK
{
    public static function getById(
        UsedByJson $path,
        ?Get $query = null,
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
