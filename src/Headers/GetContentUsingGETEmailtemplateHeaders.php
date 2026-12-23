<?php
declare(strict_types=1);

namespace MarketoSDK\Headers;

use \MarketoSDK\Enums\Rest\Asset\V2\Emailtemplate\ById\Get\HeadersXAppType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class GetContentUsingGETEmailtemplateHeaders extends Headers
{
    #[Wire('x-app-type'), Required]
    public HeadersXAppType $xAppType;
}
