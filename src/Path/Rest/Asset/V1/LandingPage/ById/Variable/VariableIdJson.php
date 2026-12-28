<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\Variable;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class VariableIdJson extends UriParams
{
    #[Format('int32')]
    public int $id;

    public string $variableId;
}
