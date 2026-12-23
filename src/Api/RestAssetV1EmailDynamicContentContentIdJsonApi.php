<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfEmailDynamicContentResponse, ResponseOfIdResponse, UpdateEmailDynamicContentRequest};
use \MarketoSDK\Path\ContentIdIdPath04947149;
use \MarketoSDK\Query\GetEmailDynamicContentUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1EmailDynamicContentContentIdJsonApi extends MarketoSDK
{
    public static function getById(
        ContentIdIdPath04947149 $path,
        ?GetEmailDynamicContentUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfEmailDynamicContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/email/{id}/dynamicContent/{contentId}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfEmailDynamicContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentIdIdPath04947149 $path,
        UpdateEmailDynamicContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/email/{id}/dynamicContent/{contentId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
