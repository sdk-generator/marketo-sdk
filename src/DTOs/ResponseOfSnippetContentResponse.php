<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfSnippetContentResponseErrors, ResponseOfSnippetContentResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSnippetContentResponse extends DTO
{
    public ResponseOfSnippetContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfSnippetContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
