<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Type15;
use \SDKRuntime\Models\DTO;

final class UpdateSnippetDynamicContentRequest extends DTO
{
    public Type15 $type;

    public string $value;
}
