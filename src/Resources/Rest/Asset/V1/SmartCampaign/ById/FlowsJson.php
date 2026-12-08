<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\SmartCampaign\ById;

final class FlowsJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/asset/v1/smartCampaign/{id}/flows.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\SmartCampaignResponseWithFlow',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Add Flow Step
     *
     * Adds a flow step to a smart campaign. Required Permissions: Read-Write Assets
     */
    public function post(int $id, \MarketoSDK\Bodies\Form\Rest\Asset\V1\SmartCampaign\ById\FlowsJson\Post $body): \MarketoSDK\DTOs\ResponseOf\SmartCampaignResponseWithFlow
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\SmartCampaignResponseWithFlow $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['id' => $id], body: $body);
        return $result;
    }
}
