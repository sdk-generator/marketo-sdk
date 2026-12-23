<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, UsedByRequestDto, UsedByResponse};
use \MarketoSDK\Headers\GetContentUsedByUsingPOSTFragmentHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2FragmentUsedbyApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        UsedByRequestDto $body,
        GetContentUsedByUsingPOSTFragmentHeaders $headers = new GetContentUsedByUsingPOSTFragmentHeaders(),
        ?Connector $connector = null,
    ): UsedByResponse|ErrorResponse|null {
        /** @var UsedByResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/usedby',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UsedByResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
