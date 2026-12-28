<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfThankYouPageResponse, UpdateThankYouPageRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\ThankYouPageJson;
use \MarketoSDK\Query\Rest\Asset\V1\Form\ById\ThankYouPageJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ThankYouPageJsonApi extends MarketoSDK
{
    public static function getById(
        ThankYouPageJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfThankYouPageResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/{id}/thankYouPage.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfThankYouPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ThankYouPageJson $path,
        UpdateThankYouPageRequest $body,
        ?Connector $connector = null,
    ): ResponseOfThankYouPageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/thankYouPage.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfThankYouPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
