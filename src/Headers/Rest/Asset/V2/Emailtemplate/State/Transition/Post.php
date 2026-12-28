<?php
declare(strict_types=1);

namespace MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\State\Transition;

use \MarketoSDK\Enums\Rest\Asset\V2\Emailtemplate\State\Transition\Post\HeadersXAppType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('x-app-type'), Required]
    public HeadersXAppType $xAppType;
}
