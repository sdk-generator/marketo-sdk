<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\Snippet\ById;

final class ContentJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/snippet/{id}/content.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\SnippetContent\\Response',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Snippet Content
     *
     * Retrieves the content of the target snippet. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public function get(int $id, ?\MarketoSDK\Params\Query\Rest\Asset\V1\Snippet\ById\ContentJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\SnippetContent\Response
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\SnippetContent\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['id' => $id], query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/asset/v1/snippet/{id}/content.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Id\\Response',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Update Snippet Content
     *
     * Updates the content of the target snippet. Required Permissions: Read-Write Assets
     */
    public function post(int $id, ?\MarketoSDK\Params\Query\Rest\Asset\V1\Snippet\ById\ContentJson\Post $query = null): \MarketoSDK\DTOs\ResponseOf\Id\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\Id\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['id' => $id], query: $query);
        return $result;
    }
}
