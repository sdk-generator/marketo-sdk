<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, SnippetContentResponseArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfSnippetContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public SnippetContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
