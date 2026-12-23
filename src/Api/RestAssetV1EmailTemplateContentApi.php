<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfEmailTemplateContentResponse;
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetTemplateContentByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailTemplateContentApi extends MarketoSDK
{
    public static function getById(
        IdPathdb55e3c2 $path,
        ?GetTemplateContentByIdUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailTemplateContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/emailTemplate/{id}/content',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailTemplateContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
