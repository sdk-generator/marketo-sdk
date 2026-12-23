<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \Psr\Http\Message\UploadedFileInterface;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ImportLeadUsingPOSTBody extends DTO
{
    #[Required]
    public string|UploadedFileInterface $file;
}
