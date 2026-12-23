<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class IdPath4757c98d extends UriParams
{
    #[Required, Format('int32')]
    public int $id;
}
