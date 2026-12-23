<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfBrowseAllProgramsErrors, ResponseOfBrowseAllProgramsResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfBrowseAllPrograms extends DTO
{
    public ResponseOfBrowseAllProgramsErrors $errors;

    public string $requestId;

    public ResponseOfBrowseAllProgramsResult $result;

    public bool $success;

    public Strings $warnings;
}
