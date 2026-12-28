<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class FormKnownVisitorDTO extends DTO
{
    public string $template;

    public string $type;
}
