<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkUsedByRequest, BulkUsedByResponse, ErrorResponse};
use \MarketoSDK\Headers\XAppTypeHeadersf29667e1;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailtemplateBulkUsedbyApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        BulkUsedByRequest $body,
        XAppTypeHeadersf29667e1 $headers = new XAppTypeHeadersf29667e1(),
        ?Connector $connector = null,
    ): BulkUsedByResponse|ErrorResponse|null {
        /** @var BulkUsedByResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/bulk/usedby',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => BulkUsedByResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
