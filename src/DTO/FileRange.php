<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class FileRange extends DTO
{
    public int $end;

    public int $start;
}
