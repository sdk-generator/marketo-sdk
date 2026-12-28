<?php
declare(strict_types=1);

namespace MarketoSDK\Headers\Rest\Asset\V2\Fragment\Bulk\Delete;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('x-app-type'), Required]
    public string $xAppType;
}
