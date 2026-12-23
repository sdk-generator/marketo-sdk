<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TextDataDTO extends DTO
{
    public string $body;

    public bool $syncFromHtml;
}
