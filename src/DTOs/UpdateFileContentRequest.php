<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFileContentRequest extends DTO
{
    #[Required]
    public string $file;

    #[Required, Format('int32')]
    public int $id;
}
