<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFragmentRequest extends DTO
{
    #[Required]
    public AppDataDTO $appData;

    public DataDTO $data;

    public string $description;

    public EditorContextDto $editorContext;

    #[Required]
    public string $name;

    #[Required]
    public FragmentSettingsDTO $settings;
}
