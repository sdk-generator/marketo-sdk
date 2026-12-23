<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ChannelProgression extends DTO
{
    public string $description;

    public bool $hidden;

    public string $name;

    #[Format('int32')]
    public int $step;

    public bool $success;

    public string $type;
}
