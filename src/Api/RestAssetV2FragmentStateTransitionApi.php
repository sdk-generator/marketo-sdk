<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, FragmentNewResponse, StateTransitionRequest};
use \MarketoSDK\Headers\XAppTypeHeadersc943665c;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2FragmentStateTransitionApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        StateTransitionRequest $body,
        XAppTypeHeadersc943665c $headers = new XAppTypeHeadersc943665c(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/state/transition',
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
