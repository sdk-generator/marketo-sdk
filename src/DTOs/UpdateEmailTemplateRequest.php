<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateEmailTemplateRequest extends DTO
{
    public DataDTO $data;

    public string $description;

    public EditorContextDto $editorContext;

    public string $name;
}
