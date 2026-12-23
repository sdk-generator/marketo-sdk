<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfFolderContentResponseErrors, ResponseOfFolderContentResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfFolderContentResponse extends DTO
{
    public ResponseOfFolderContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfFolderContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
