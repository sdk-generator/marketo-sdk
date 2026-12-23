<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UsedByResponseResult;
use \SDKRuntime\Models\DTO;

final class UsedByResponse extends DTO
{
    public PageDetailsDTO $pageDetails;

    public string $requestId;

    public UsedByResponseResult $result;

    public bool $success;
}
