<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\Type5;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Folder extends DTO
{
    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public Type5 $type;
}
