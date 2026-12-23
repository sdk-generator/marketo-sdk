<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FragmentNewResponseResult;
use \SDKRuntime\Models\DTO;

final class FragmentNewResponse extends DTO
{
    public string $requestId;

    public FragmentNewResponseResult $result;

    public bool $success;
}
