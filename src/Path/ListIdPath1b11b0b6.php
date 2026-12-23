<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class ListIdPath1b11b0b6 extends UriParams
{
    #[Required, Format('int32')]
    public int $listId;
}
