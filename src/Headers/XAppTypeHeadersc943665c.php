<?php
declare(strict_types=1);

namespace MarketoSDK\Headers;

use \MarketoSDK\Enums\XAppType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class XAppTypeHeadersc943665c extends Headers
{
    #[Wire('x-app-type'), Required]
    public XAppType $xAppType;
}
