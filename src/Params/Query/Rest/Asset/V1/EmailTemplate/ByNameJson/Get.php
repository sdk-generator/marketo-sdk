<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\EmailTemplate\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $name;
    public ?\MarketoSDK\Enums\Status\ContentResponseEnum $status;

    public function __construct(string $name, \MarketoSDK\Enums\Status\ContentResponseEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->name = $name;
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
