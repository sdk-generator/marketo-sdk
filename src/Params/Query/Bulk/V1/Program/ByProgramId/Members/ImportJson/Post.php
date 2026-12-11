<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\Program\ByProgramId\Members\ImportJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'format',
        'programMemberStatus',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public \MarketoSDK\Enums\Format\MembersImportJsonEnum $format;
    public string $programMemberStatus;

    public function __construct(\MarketoSDK\Enums\Format\MembersImportJsonEnum $format, string $programMemberStatus)
    {
        $this->format = $format;
        $this->programMemberStatus = $programMemberStatus;
        $this->validateLevel('request');
    }
}
