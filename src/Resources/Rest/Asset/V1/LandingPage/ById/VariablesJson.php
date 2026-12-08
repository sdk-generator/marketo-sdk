<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\LandingPage\ById;

final class VariablesJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/landingPage/{id}/variables.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\LandingPageVariable\\Response',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Landing Page Variables
     */
    public function get(int $id, ?\MarketoSDK\Params\Query\Rest\Asset\V1\LandingPage\ById\VariablesJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\LandingPageVariable\Response
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\LandingPageVariable\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['id' => $id], query: $query);
        return $result;
    }
}
