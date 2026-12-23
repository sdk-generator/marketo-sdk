<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class ContentIdIdPath8bc0a119 extends UriParams
{
    #[Required]
    public string $contentId;

    #[Required, Format('int32')]
    public int $id;
}
