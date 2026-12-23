<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, UsedByRequestDto, UsedByResponse};
use \MarketoSDK\Headers\GetContentUsedByUsingPOSTEmailtemplateHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailtemplateUsedbyApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        UsedByRequestDto $body,
        GetContentUsedByUsingPOSTEmailtemplateHeaders $headers = new GetContentUsedByUsingPOSTEmailtemplateHeaders(),
        ?Connector $connector = null,
    ): UsedByResponse|ErrorResponse|null {
        /** @var UsedByResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/usedby',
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
