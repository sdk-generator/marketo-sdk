<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VisitorData extends DTO
{
    public string $leadClientIpAddress;

    public string $pageURL;

    public string $queryString;

    public string $userAgentString;
}
