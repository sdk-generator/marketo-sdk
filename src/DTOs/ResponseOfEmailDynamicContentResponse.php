<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ResponseOfEmailDynamicContentResponseErrors, ResponseOfEmailDynamicContentResponseResult, Strings
};
use \SDKRuntime\Models\DTO;

final class ResponseOfEmailDynamicContentResponse extends DTO
{
    public ResponseOfEmailDynamicContentResponseErrors $errors;

    public string $requestId;

    public ResponseOfEmailDynamicContentResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
