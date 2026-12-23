<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\BulkUsedByResponseResult;
use \SDKRuntime\Models\DTO;

final class BulkUsedByResponse extends DTO
{
    public string $requestId;

    public BulkUsedByResponseResult $result;

    public bool $success;
}
