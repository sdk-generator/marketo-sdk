<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailTemplateNewResponse, ErrorResponse, StateTransitionRequest};
use \MarketoSDK\Headers\StateTransitionUsingPOSTEmailtemplateHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailtemplateStateTransitionApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        StateTransitionRequest $body,
        StateTransitionUsingPOSTEmailtemplateHeaders $headers = new StateTransitionUsingPOSTEmailtemplateHeaders(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/state/transition',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => EmailTemplateNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
