<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSubmitForm, SubmitFormRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SubmitFormJsonApi extends MarketoSDK
{
    public static function post(
        SubmitFormRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSubmitForm {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads/submitForm.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSubmitForm::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
