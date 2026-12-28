<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FragmentDetailDTOArray;
use \SDKRuntime\Models\DTO;

final class FragmentNewResponse extends DTO
{
    public string $requestId;

    public FragmentDetailDTOArray $result;

    public bool $success;
}
