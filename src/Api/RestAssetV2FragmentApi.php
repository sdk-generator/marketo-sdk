<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateFragmentRequest, ErrorResponse, FragmentNewResponse};
use \MarketoSDK\Headers\{CreateContentUsingPOSTFragmentHeaders, GetContentUsingGETFragmentHeaders};
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2FragmentApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        CreateFragmentRequest $body,
        CreateContentUsingPOSTFragmentHeaders $headers = new CreateContentUsingPOSTFragmentHeaders(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment',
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

    public static function getById(
        string $id,
        AccessTokenQuery $query,
        GetContentUsingGETFragmentHeaders $headers = new GetContentUsingGETFragmentHeaders(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/fragment/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => FragmentNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
