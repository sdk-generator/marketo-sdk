<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\Customobjects\ByApiName\ImportJson;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'format',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public \MarketoSDK\Enums\Format\NameImportJsonEnum $format;

    public function __construct(\MarketoSDK\Enums\Format\NameImportJsonEnum $format)
    {
        $this->format = $format;
        $this->validateLevel('request');
    }
}
