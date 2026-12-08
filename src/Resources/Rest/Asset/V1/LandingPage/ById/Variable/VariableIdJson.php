<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\LandingPage\ById\Variable;

final class VariableIdJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/asset/v1/landingPage/{id}/variable/{variableId}.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\LandingPageVariable\\Response',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Update Landing Page Variable
     *
     * Updates the value of the given variable. Required Permissions: Read-Write Assets
     */
    public function post(\MarketoSDK\PathParams\Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJson $identifier, ?\MarketoSDK\Params\Query\Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJson\Post $query = null): \MarketoSDK\DTOs\ResponseOf\LandingPageVariable\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\LandingPageVariable\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, query: $query);
        return $result;
    }
}
