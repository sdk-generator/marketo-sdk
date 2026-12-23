<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkGetRequest, EmailNewResponse, ErrorResponse};
use \MarketoSDK\Headers\XAppTypeHeadersf29667e1;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailBulkGetApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        BulkGetRequest $body,
        XAppTypeHeadersf29667e1 $headers = new XAppTypeHeadersf29667e1(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/bulk/get',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => EmailNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
