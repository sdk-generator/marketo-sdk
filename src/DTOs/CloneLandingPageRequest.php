<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CloneLandingPageRequest extends DTO
{
    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $name;

    #[Format('int32')]
    public int $template;
}
