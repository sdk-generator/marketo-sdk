<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SnippetContentResponse extends DTO
{
    public string $content;

    #[Required]
    public string $type;
}
