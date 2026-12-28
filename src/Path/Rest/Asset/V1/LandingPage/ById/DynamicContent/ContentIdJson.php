<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\DynamicContent;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class ContentIdJson extends UriParams
{
    public string $contentId;

    #[Format('int32')]
    public int $id;
}
