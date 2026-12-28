<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CostRequest extends DTO
{
    #[Required, Format('int32')]
    public int $cost;

    public string $note;

    #[Required]
    public string $startDate;
}
