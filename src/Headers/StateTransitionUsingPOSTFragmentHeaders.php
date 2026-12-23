<?php
declare(strict_types=1);

namespace MarketoSDK\Headers;

use \MarketoSDK\Enums\Rest\Asset\V2\Fragment\State\Transition\Post\HeadersXAppType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class StateTransitionUsingPOSTFragmentHeaders extends Headers
{
    #[Wire('x-app-type'), Required]
    public HeadersXAppType $xAppType;
}
