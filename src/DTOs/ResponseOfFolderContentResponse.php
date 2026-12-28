<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, FolderContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFolderContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public FolderContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
