<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class FileFolder extends DTO
{
    #[Format('int32')]
    public int $id;

    public string $name;

    public string $type;
}
