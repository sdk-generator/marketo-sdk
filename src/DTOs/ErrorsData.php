<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ErrorCountArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorsData extends DTO
{
    #[Required]
    public string $date;

    public ErrorCountArray $errors;

    #[Format('int32')]
    public int $total;
}
