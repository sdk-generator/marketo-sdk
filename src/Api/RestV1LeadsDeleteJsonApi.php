<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteLeadRequest, ResponseOfLead};
use \MarketoSDK\Query\DeleteLeadsUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1LeadsDeleteJsonApi extends MarketoSDK
{
    public static function post(
        DeleteLeadRequest|null $body = null,
        ?DeleteLeadsUsingPOSTQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads/delete.json',
            query: $query,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
