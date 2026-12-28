<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailTemplateDetailDTOArray;
use \SDKRuntime\Models\DTO;

final class EmailTemplateNewResponse extends DTO
{
    public string $requestId;

    public EmailTemplateDetailDTOArray $result;

    public bool $success;
}
