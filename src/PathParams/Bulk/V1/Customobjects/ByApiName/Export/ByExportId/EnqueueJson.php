<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Bulk\V1\Customobjects\ByApiName\Export\ByExportId;

final class EnqueueJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'apiName',
        'exportId',
    ];

    public string $apiName;
    public string $exportId;

    public function __construct(string $apiName, string $exportId)
    {
        $this->apiName = $apiName;
        $this->exportId = $exportId;
        $this->validateLevel('request');
    }
}
