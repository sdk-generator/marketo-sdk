<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSnippetResponseErrors, ResponseOfSnippetResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSnippetResponse extends DTO
{
    public ResponseOfSnippetResponseErrors $errors;

    public string $requestId;

    public ResponseOfSnippetResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
