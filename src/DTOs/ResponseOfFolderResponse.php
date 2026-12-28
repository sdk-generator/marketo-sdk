<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, FolderResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFolderResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public FolderResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
