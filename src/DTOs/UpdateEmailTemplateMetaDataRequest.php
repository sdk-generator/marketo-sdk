<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateEmailTemplateMetaDataRequest extends DTO
{
    public string $description;

    public string $name;
}
