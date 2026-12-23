<?php
declare(strict_types=1);

namespace MarketoSDK\Headers;

use \SDKRuntime\Request\Headers;

final class RangeHeaders extends Headers
{
    public string $Range;
}
