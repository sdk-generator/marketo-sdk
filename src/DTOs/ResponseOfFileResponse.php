<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, FileResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFileResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public FileResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
