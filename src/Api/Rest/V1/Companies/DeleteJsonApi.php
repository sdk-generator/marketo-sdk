<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Companies;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteCompanyRequest, ResponseOfCompany};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function post(
        DeleteCompanyRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCompany {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/companies/delete.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCompany::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
