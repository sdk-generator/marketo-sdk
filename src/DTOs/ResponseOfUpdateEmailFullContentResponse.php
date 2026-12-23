<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfUpdateEmailFullContentResponseErrors, ResponseOfUpdateEmailFullContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfUpdateEmailFullContentResponse extends DTO
{
    public ResponseOfUpdateEmailFullContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfUpdateEmailFullContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
