<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class FragmentFilterResponse extends DTO
{
    public string $requestId;

    public FragmentFilterResult $result;

    public bool $success;
}
