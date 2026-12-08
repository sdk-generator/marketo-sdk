<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\Email\ById\Content\ByModuleId;

final class DuplicateJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/asset/v1/email/{id}/content/{moduleId}/duplicate.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\EmailModule\\Response',
        'validation' => [
            'id' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Duplicate Email Module
     *
     * Creates a copy of the designated module in an email. Required Permissions: Read-Write Assets
     */
    public function post(\MarketoSDK\PathParams\Rest\Asset\V1\Email\ById\Content\ByModuleId\DuplicateJson $identifier, ?\MarketoSDK\Params\Query\Rest\Asset\V1\Email\ById\Content\ByModuleId\DuplicateJson\Post $query = null): \MarketoSDK\DTOs\ResponseOf\EmailModule\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\EmailModule\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, query: $query);
        return $result;
    }
}
