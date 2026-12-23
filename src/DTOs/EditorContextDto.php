<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class EditorContextDto extends DTO
{
    public stdClass $dynamicContent;
}
