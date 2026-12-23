<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailNewResponse, ErrorResponse, StateTransitionRequest};
use \MarketoSDK\Headers\StateTransitionUsingPOSTEmailHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailStateTransitionApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        StateTransitionRequest $body,
        StateTransitionUsingPOSTEmailHeaders $headers = new StateTransitionUsingPOSTEmailHeaders(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/state/transition',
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
