<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ContentWaveErrorDTOErrorPosition extends DTO
{
    #[Format('int32')]
    public int $column;

    #[Format('int32')]
    public int $line;
}
