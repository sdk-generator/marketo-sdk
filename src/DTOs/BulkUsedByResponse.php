<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\BulkUsedByItemDTOArray;
use \SDKRuntime\Models\DTO;

final class BulkUsedByResponse extends DTO
{
    public string $requestId;

    public BulkUsedByItemDTOArray $result;

    public bool $success;
}
