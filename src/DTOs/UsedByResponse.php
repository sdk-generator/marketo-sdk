<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UsedByItemDTOArray;
use \SDKRuntime\Models\DTO;

final class UsedByResponse extends DTO
{
    public PageDetailsDTO $pageDetails;

    public string $requestId;

    public UsedByItemDTOArray $result;

    public bool $success;
}
