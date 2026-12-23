<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteResponse, ErrorResponse};
use \MarketoSDK\Headers\DeleteContentUsingPOSTFragmentHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2FragmentDeleteApi extends MarketoSDK
{
    public static function postById(
        string $id,
        AccessTokenQuery $query,
        DeleteContentUsingPOSTFragmentHeaders $headers = new DeleteContentUsingPOSTFragmentHeaders(),
        ?Connector $connector = null,
    ): DeleteResponse|ErrorResponse|null {
        /** @var DeleteResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/{id}/delete',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => DeleteResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
