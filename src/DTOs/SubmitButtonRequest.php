<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class SubmitButtonRequest extends DTO
{
    #[Format('int32')]
    public int $buttonPosition;

    public string $buttonStyle;

    public string $label;

    public string $waitingLabel;
}
