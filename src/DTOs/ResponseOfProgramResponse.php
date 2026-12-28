<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, ProgramResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfProgramResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public ProgramResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
