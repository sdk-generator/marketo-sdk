<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLead, ResponseOfLeadPartition, UpdateLeadPartitionRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PartitionsJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfLeadPartition {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/partitions.json',
            auth: [],
            responses: [200 => ResponseOfLeadPartition::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        UpdateLeadPartitionRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLead {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/leads/partitions.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLead::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
