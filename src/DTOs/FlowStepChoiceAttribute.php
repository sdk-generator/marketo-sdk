<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FlowStepChoiceAttribute extends DTO
{
    #[Format('int32')]
    public int $activityTypeAttribId;

    public string $dataType;

    public string $format;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;

    public bool $primary;

    public string $value;
}
