<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class HtmlIdIdPath extends UriParams
{
    #[Required]
    public string $htmlId;

    #[Required, Format('int32')]
    public int $id;
}
