<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings, TokenResponseArray};
use \SDKRuntime\Models\DTO;

final class ResponseOfTokenResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public TokenResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
