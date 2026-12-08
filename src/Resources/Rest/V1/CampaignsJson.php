<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1;

final class CampaignsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/campaigns.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Campaign',
    ];

    /**
     * Get Campaigns
     *
     * Returns a list of campaign records. Required Permissions: Read-Only Campaigns, Read-Write Campaigns<br><br><b>Note: This endpoint has been superseded.</b>  Use <a href="https://developer.adobe.com/marketo-apis/api/asset/#operation/getAllSmartCampaignsGET">Get Smart Campaigns</a> endpoint instead.
     */
    public function get(?\MarketoSDK\Params\Query\Rest\V1\CampaignsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Campaign
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\Campaign $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
