<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\V1\Customobjects\Schema\ByApiName\ByFieldApiName;

final class UpdateFieldJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'apiName',
        'fieldApiName',
    ];

    public string $apiName;
    public string $fieldApiName;

    public function __construct(string $apiName, string $fieldApiName)
    {
        $this->apiName = $apiName;
        $this->fieldApiName = $fieldApiName;
        $this->validateLevel('request');
    }
}
