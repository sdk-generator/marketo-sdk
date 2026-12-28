<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJson;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required, Format('int32')]
    public int $value;
}
