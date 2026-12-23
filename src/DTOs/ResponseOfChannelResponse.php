<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ResponseOfChannelResponseErrors, ResponseOfChannelResponseResult, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfChannelResponse extends DTO
{
    public ResponseOfChannelResponseErrors $errors;

    public string $requestId;

    public ResponseOfChannelResponseResult $result;

    public bool $success;

    public Strings $warnings;
}
