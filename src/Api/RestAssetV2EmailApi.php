<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateEmailV2Request, EmailNewResponse, ErrorResponse};
use \MarketoSDK\Headers\{CreateContentUsingPOSTEmailHeaders, GetContentUsingGETEmailHeaders};
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2EmailApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        CreateEmailV2Request $body,
        CreateContentUsingPOSTEmailHeaders $headers = new CreateContentUsingPOSTEmailHeaders(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email',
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

    public static function getById(
        string $id,
        AccessTokenQuery $query,
        GetContentUsingGETEmailHeaders $headers = new GetContentUsingGETEmailHeaders(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/email/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => EmailNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
