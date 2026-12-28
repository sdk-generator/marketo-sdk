<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfCompany, SyncCompanyRequest};
use \MarketoSDK\Query\Rest\V1\CompaniesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CompaniesJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfCompany {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/companies.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfCompany::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncCompanyRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCompany {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/companies.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCompany::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
