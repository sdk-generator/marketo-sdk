<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate\State;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailTemplateNewResponse, ErrorResponse, StateTransitionRequest};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\State\Transition\Post as TransitionPost;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\State\Transition\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TransitionApi extends MarketoSDK
{
    public static function post(
        Post $query,
        StateTransitionRequest $body,
        TransitionPost $headers = new TransitionPost(),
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
