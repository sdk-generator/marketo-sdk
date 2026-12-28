<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Email\ById\Content;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class HtmlIdJson extends UriParams
{
    public string $htmlId;

    #[Format('int32')]
    public int $id;
}
