<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ErrorsDataErrors;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ErrorsData extends DTO
{
    #[Required]
    public string $date;

    public ErrorsDataErrors $errors;

    #[Format('int32')]
    public int $total;
}
