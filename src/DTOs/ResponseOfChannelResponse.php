<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ChannelResponseArray, ErrorArray, Strings};
use \SDKRuntime\Models\DTO;

final class ResponseOfChannelResponse extends DTO
{
    public ErrorArray $errors;

    public string $requestId;

    public ChannelResponseArray $result;

    public bool $success;

    public Strings $warnings;
}
