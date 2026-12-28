<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings, TagResponseGetAllArray};
use \SDKRuntime\Models\DTO;

final class ResponseOfTagResponseGetAll extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public TagResponseGetAllArray $result;

    public bool $success;

    public Strings $warnings;
}
