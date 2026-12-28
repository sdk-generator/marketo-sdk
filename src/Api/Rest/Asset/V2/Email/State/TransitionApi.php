<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Email\State;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailNewResponse, ErrorResponse, StateTransitionRequest};
use \MarketoSDK\Headers\Rest\Asset\V2\Email\State\Transition\Post as TransitionPost;
use \MarketoSDK\Query\Rest\Asset\V2\Email\State\Transition\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TransitionApi extends MarketoSDK
{
    public static function post(
        Post $query,
        StateTransitionRequest $body,
        TransitionPost $headers = new TransitionPost(),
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
