<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateEmailTemplateContentRequest extends DTO
{
    public string $content;
}
