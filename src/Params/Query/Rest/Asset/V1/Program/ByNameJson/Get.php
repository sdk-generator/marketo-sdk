<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\Program\ByNameJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $includeCosts;
    public ?bool $includeTags;
    public string $name;

    public function __construct(string $name, bool|null|\SDKGenerator\Runtime\Omitted $includeCosts = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $includeTags = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($includeCosts !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeCosts = $includeCosts;
        }
        if ($includeTags !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeTags = $includeTags;
        }
        $this->name = $name;
        $this->validateLevel('request');
    }
}
