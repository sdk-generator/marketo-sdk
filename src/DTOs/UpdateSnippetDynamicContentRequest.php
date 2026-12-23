<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\UpdateSnippetDynamicContentRequestType;
use \SDKRuntime\Models\DTO;

final class UpdateSnippetDynamicContentRequest extends DTO
{
    public UpdateSnippetDynamicContentRequestType $type;

    public string $value;
}
