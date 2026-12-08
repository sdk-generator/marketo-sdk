<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\SmartCampaign\ById;

final class AutoSuggestJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/smartCampaign/{id}/autoSuggest.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\AutoSuggestValue',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Auto Suggest for Smart Campaign
     *
     * Returns suggested values for configuring a flow step choice. Required Permissions: Read-Only Assets
     */
    public function get(int $id, ?\MarketoSDK\Params\Query\Rest\Asset\V1\SmartCampaign\ById\AutoSuggestJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\AutoSuggestValue
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\AutoSuggestValue $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['id' => $id], query: $query);
        return $result;
    }
}
