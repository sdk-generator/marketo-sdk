<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DeleteResponse extends DTO
{
    public string $requestId;

    public bool $success;
}
