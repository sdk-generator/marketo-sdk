<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateFragmentRequest extends DTO
{
    public DataDTO $data;

    public string $description;

    public EditorContextDto $editorContext;

    public string $name;

    public UpdateFragmentSettingsDTO $settings;
}
