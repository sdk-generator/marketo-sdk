<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BulkUsedByItemDTO extends DTO
{
    #[Format('int32')]
    public int $count;

    public string $id;

    public string $name;

    public bool $used;
}
