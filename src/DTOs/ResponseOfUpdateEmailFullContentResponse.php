<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ErrorArray, Strings, UpdateEmailFullContentResponseArray};
use \SDKRuntime\Models\DTO;

final class ResponseOfUpdateEmailFullContentResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public UpdateEmailFullContentResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
