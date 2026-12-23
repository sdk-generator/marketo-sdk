<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, FragmentNewResponse, UpdateFragmentRequest};
use \MarketoSDK\Headers\UpdateContentUsingPOSTFragmentHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2FragmentUpdateApi extends MarketoSDK
{
    public static function postById(
        string $id,
        AccessTokenQuery $query,
        UpdateFragmentRequest|null $body = null,
        UpdateContentUsingPOSTFragmentHeaders $headers = new UpdateContentUsingPOSTFragmentHeaders(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/{id}/update',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => FragmentNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
