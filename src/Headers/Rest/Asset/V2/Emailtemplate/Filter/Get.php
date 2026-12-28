<?php
declare(strict_types=1);

namespace MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\Filter;

use \MarketoSDK\Enums\Rest\Asset\V2\Emailtemplate\Filter\Get\HeadersXAppType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('x-app-type'), Required]
    public HeadersXAppType $xAppType;
}
