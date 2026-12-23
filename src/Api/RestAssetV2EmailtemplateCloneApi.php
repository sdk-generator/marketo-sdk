<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneAssetRequest, EmailTemplateNewResponse, ErrorResponse};
use \MarketoSDK\Headers\CloneContentUsingPOSTEmailtemplateHeaders;
use \MarketoSDK\Query\AccessTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV2EmailtemplateCloneApi extends MarketoSDK
{
    public static function post(
        AccessTokenQuery $query,
        CloneAssetRequest $body,
        CloneContentUsingPOSTEmailtemplateHeaders $headers = new CloneContentUsingPOSTEmailtemplateHeaders(),
        ?Connector $connector = null,
    ): EmailTemplateNewResponse|ErrorResponse|null {
        /** @var EmailTemplateNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/clone',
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
