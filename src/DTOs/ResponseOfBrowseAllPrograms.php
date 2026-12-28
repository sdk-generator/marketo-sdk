<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{BrowseAllProgramsArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfBrowseAllPrograms extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public BrowseAllProgramsArray $result;

    public bool $success;

    public Strings $warnings;
}
