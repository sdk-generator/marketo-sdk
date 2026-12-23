<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FragmentContentDTOAssociatedStates;
use \SDKRuntime\Models\DTO;

final class FragmentDetailDTO extends DTO
{
    public AppDataDTO $appData;

    public string $appType;

    public FragmentContentDTOAssociatedStates $associatedStates;

    public string $description;

    public EditorContextDto $editorContext;

    public string $externalId;

    public string $id;

    public ContentMetadataDTO $metadata;

    public string $name;

    public string $scriptEngine;

    public FragmentSettingsDTO $settings;

    public string $state;

    public string $status;

    public string $themeId;

    public ThumbnailDTO $thumbnail;

    public string $virtualId;

    public DataDTO $data;
}
