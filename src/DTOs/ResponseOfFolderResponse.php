<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfFolderResponseErrors, ResponseOfFolderResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFolderResponse extends DTO
{
    public ResponseOfFolderResponseErrors $errors;

    public string $requestId;

    public ResponseOfFolderResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
