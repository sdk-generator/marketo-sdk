<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings, TagResponseArray};
use \SDKRuntime\Models\DTO;

final class ResponseOfTagResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public TagResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
