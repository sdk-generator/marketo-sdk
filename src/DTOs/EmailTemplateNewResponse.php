<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailTemplateNewResponseResult;
use \SDKRuntime\Models\DTO;

final class EmailTemplateNewResponse extends DTO
{
    public string $requestId;

    public EmailTemplateNewResponseResult $result;

    public bool $success;
}
