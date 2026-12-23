<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class GetFilesRequest extends DTO
{
    public Folder $folder;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;
}
