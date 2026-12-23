<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneAssetRequest, EmailNewResponse, ErrorResponse};
use \MarketoSDK\Headers\CloneContentUsingPOSTEmailHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailCloneApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        CloneAssetRequest $body,
        CloneContentUsingPOSTEmailHeaders $headers = new CloneContentUsingPOSTEmailHeaders(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/clone',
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
