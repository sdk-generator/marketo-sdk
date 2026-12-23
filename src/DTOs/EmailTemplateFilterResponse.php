<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailTemplateFilterResponse extends DTO
{
    public string $requestId;

    public EmailTemplateFilterResult $result;

    public bool $success;
}
