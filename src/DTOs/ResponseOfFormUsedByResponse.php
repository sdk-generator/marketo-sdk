<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, FormUsedByResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFormUsedByResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public FormUsedByResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
