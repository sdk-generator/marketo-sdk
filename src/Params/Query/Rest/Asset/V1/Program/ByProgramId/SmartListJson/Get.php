<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Program\ByProgramId\SmartListJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $includeRules;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $includeRules = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($includeRules !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeRules = $includeRules;
        }
        $this->validateLevel('request');
    }
}
