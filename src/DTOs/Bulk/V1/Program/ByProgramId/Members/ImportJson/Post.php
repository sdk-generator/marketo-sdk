<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs\Bulk\V1\Program\ByProgramId\Members\ImportJson;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string|UploadedFileInterface $file;
}
