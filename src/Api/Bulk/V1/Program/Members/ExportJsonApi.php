<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\Members;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponseWithToken;
use \MarketoSDK\Query\Bulk\V1\Program\Members\ExportJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ExportJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfExportResponseWithToken {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/program/members/export.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfExportResponseWithToken::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
