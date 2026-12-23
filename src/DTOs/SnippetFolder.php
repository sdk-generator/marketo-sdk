<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Type5;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SnippetFolder extends DTO
{
    #[Required]
    public string $folderName;

    #[Required]
    public Type5 $type;

    #[Required, Format('int32')]
    public int $value;
}
