<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class FolderContentResponse extends DTO
{
    public int $id;

    public string $type;
}
