<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EmailFilterResponse extends DTO
{
    public string $requestId;

    public EmailFilterResult $result;

    public bool $success;
}
