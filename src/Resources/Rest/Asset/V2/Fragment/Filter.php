<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V2\Fragment;

final class Filter extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v2/fragment/filter',
        'success' => [
            200,
            'default',
        ],
        'errors' => [
            'default' => '\\MarketoSDK\\DTOs\\ErrorResponse',
        ],
        'errorResponses' => [
            'default' => [
                'type' => '\\MarketoSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\MarketoSDK\\DTOs\\Fragment\\Filter\\Response',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\MarketoSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * List Fragments
     *
     * Filters and lists fragments by the given criteria. Required Permissions: Read-Only Assets, Access Design Studio, Access Snippet.
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V2\Fragment\Filter\Get $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Fragment\Filter\Get $headers = null): \MarketoSDK\DTOs\Fragment\Filter\Response|\MarketoSDK\DTOs\ErrorResponse|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        if ($headers === null) {
            throw new \InvalidArgumentException('Required header parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\Fragment\Filter\Response|\MarketoSDK\DTOs\ErrorResponse|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }
}
