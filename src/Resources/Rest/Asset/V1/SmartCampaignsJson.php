<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1;

final class SmartCampaignsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/smartCampaigns.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\SmartCampaign\\Response',
    ];

    /**
     * Get Smart Campaigns
     *
     * Retrieves all smart campaigns. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaignsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\SmartCampaign\Response
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\SmartCampaign\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/asset/v1/smartCampaigns.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\SmartCampaign\\Response',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Create\\SmartCampaign\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create Smart Campaign
     *
     * Creates a new smart campaign. Required Permissions: Read-Write Assets
     */
    public function post(\MarketoSDK\DTOs\Create\SmartCampaign\Request $body): \MarketoSDK\DTOs\ResponseOf\SmartCampaign\Response
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\SmartCampaign\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
