<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\Content\ByContentId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class DeleteJson extends UriParams
{
    public string $contentId;

    #[Format('int32')]
    public int $id;
}
