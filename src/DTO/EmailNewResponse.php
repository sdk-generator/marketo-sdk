<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\EmailNewResponseResult;
use \SDKRuntime\Models\DTO;

final class EmailNewResponse extends DTO
{
    public string $requestId;

    public EmailNewResponseResult $result;

    public bool $success;
}
