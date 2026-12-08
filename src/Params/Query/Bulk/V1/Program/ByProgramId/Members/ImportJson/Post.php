<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\Program\ByProgramId\Members\ImportJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'format',
        'programMemberStatus',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'format' => 'format',
            'programMemberStatus' => 'programMemberStatus',
        ],
    ];

    public \MarketoSDK\Enums\Bulk\V1\Program\ByProgramId\Members\ImportJson\Post\Query\QueryFormatEnum $format;
    public string $programMemberStatus;

    public function __construct(\MarketoSDK\Enums\Bulk\V1\Program\ByProgramId\Members\ImportJson\Post\Query\QueryFormatEnum $format, string $programMemberStatus)
    {
        $this->format = $format;
        $this->programMemberStatus = $programMemberStatus;
        $this->validateLevel('request');
    }
}
