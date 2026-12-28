<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, LpTemplateGetContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfLpTemplateGetContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public LpTemplateGetContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
