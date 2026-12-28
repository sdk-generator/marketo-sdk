<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailDetailDTOArray;
use \SDKRuntime\Models\DTO;

final class EmailNewResponse extends DTO
{
    public string $requestId;

    public EmailDetailDTOArray $result;

    public bool $success;
}
