<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateEmailTemplateV2Request, EmailTemplateNewResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\Post as EmailtemplatePost;
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\ById\Get as ByIdGet;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\Post;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\ById\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class EmailtemplateApi extends MarketoSDK
{
    public static function post(
        Post $query,
        CreateEmailTemplateV2Request $body,
        EmailtemplatePost $headers = new EmailtemplatePost(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate',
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

    public static function getById(
        string $id,
        Get $query,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/emailtemplate/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => EmailTemplateNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
