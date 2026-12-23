<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfGetEmailFullContentResponseErrors, ResponseOfGetEmailFullContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfGetEmailFullContentResponse extends DTO
{
    public ResponseOfGetEmailFullContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfGetEmailFullContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
