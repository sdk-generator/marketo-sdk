<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\FolderType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SnippetFolder extends DTO
{
    #[Required]
    public string $folderName;

    #[Required]
    public FolderType $type;

    #[Required, Format('int32')]
    public int $value;
}
