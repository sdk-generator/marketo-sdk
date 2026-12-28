<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SnippetResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSnippetResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SnippetResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
