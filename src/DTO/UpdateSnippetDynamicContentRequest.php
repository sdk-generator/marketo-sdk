<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Enums\Type14;
use \SDKRuntime\Models\DTO;

final class UpdateSnippetDynamicContentRequest extends DTO
{
    public Type14 $type;

    public string $value;
}
