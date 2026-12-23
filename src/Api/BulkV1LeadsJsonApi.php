<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportLeadResponse;
use \MarketoSDK\DTOs\Bulk\V1\LeadsJson\Post;
use \MarketoSDK\Query\ImportLeadUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1LeadsJsonApi extends MarketoSDK
{
    public static function post(
        ImportLeadUsingPOSTQuery $query,
        Post $body,
        ?Connector $connector = null,
    ): ResponseOfImportLeadResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/leads.json',
            query: $query,
            body: $body,
            contentType: 'multipart/form-data',
            auth: [],
            responses: [200 => ResponseOfImportLeadResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
