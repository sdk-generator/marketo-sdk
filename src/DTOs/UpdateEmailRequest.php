<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateEmailRequest extends DTO
{
    public DataDTO $data;

    public string $description;

    public EditorContextDto $editorContext;

    public UpdateEmailHeadersDTO $headers;

    public string $name;

    public EmailSettingsDTO $settings;

    public string $templateId;
}
