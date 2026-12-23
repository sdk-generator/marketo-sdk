<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkDeleteRequest, DeleteResponse, ErrorResponse};
use \MarketoSDK\Headers\XAppTypeHeadersf29667e1;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailtemplateBulkDeleteApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        BulkDeleteRequest $body,
        XAppTypeHeadersf29667e1 $headers = new XAppTypeHeadersf29667e1(),
        ?Connector $connector = null,
    ): DeleteResponse|ErrorResponse|null {
        /** @var DeleteResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/bulk/delete',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => DeleteResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
