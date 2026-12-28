<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Lists\ByListId\Leads;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ListOperationRequest, ResponseOfListOperationOutputData};
use \MarketoSDK\Path\Rest\V1\Lists\ByListId\Leads\IsmemberJson;
use \MarketoSDK\Query\Rest\V1\Lists\ByListId\Leads\IsmemberJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IsmemberJsonApi extends MarketoSDK
{
    public static function getByListId(
        IsmemberJson $path,
        ListOperationRequest|null $body = null,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfListOperationOutputData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/lists/{listId}/leads/ismember.json',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfListOperationOutputData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
