<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteResponse, ErrorResponse};
use \MarketoSDK\Headers\DeleteContentUsingPOSTEmailHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestAssetV2EmailDeleteApi extends MarketoSDK
{
    public static function postById(
        string $id,
        AccessTokenQuery $query,
        DeleteContentUsingPOSTEmailHeaders $headers = new DeleteContentUsingPOSTEmailHeaders(),
        ?Connector $connector = null,
    ): DeleteResponse|ErrorResponse|null {
        /** @var DeleteResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/{id}/delete',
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
