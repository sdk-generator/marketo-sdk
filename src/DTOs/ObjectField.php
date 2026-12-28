<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ObjectField extends DTO
{
    public bool $crmManaged;

    public string $dataType;

    public string $displayName;

    #[Format('int32')]
    public int $length;

    public string $name;

    public bool $updateable;
}
