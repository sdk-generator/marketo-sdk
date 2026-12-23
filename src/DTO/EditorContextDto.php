<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class EditorContextDto extends DTO
{
    public stdClass $dynamicContent;
}
