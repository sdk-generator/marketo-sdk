<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\AssociatedStateDTOArray;
use \SDKRuntime\Models\DTO;

final class EmailDetailDTO extends DTO
{
    public EmailAppDataResponseDTO $appData;

    public string $appType;

    public AssociatedStateDTOArray $associatedStates;

    public string $description;

    public EditorContextDto $editorContext;

    public string $externalId;

    public EmailHeadersDTO $headers;

    public string $id;

    public ContentMetadataDTO $metadata;

    public string $name;

    public string $scriptEngine;

    public EmailSettingsResponseDTO $settings;

    public string $state;

    public string $status;

    public string $templateId;

    public string $virtualId;

    public DataDTO $data;
}
