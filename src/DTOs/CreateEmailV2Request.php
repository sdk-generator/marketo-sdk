<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateEmailV2Request extends DTO
{
    #[Required]
    public EmailAppDataDTO $appData;

    public DataDTO $data;

    public string $description;

    public EditorContextDto $editorContext;

    #[Required]
    public EmailHeadersDTO $headers;

    #[Required]
    public string $name;

    public EmailSettingsDTO $settings;

    public string $templateId;
}
