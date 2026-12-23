<?php
declare(strict_types=1);

namespace MarketoSDK\Headers;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class XAppTypeHeadersf29667e1 extends Headers
{
    #[Wire('x-app-type'), Required]
    public string $xAppType;
}
