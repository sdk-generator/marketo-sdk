<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailNewResponse, ErrorResponse, UpdateEmailRequest};
use \MarketoSDK\Headers\UpdateContentUsingPOSTEmailHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2EmailUpdateApi extends MarketoSDK
{
    public static function postById(
        string $id,
        AccessTokenQuery $query,
        UpdateEmailRequest|null $body = null,
        UpdateContentUsingPOSTEmailHeaders $headers = new UpdateContentUsingPOSTEmailHeaders(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/{id}/update',
            path: new UriParams(['id' => $id]),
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
