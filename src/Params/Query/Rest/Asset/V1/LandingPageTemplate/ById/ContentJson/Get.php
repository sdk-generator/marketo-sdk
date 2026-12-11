<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\MarketoSDK\Enums\Status\ContentResponseEnum $status;

    public function __construct(\MarketoSDK\Enums\Status\ContentResponseEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
