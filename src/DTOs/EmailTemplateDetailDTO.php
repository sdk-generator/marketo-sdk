<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailTemplateContentDTOAssociatedStates;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailTemplateDetailDTO extends DTO
{
    public AppDataDTO $appData;

    public string $appType;

    public EmailTemplateContentDTOAssociatedStates $associatedStates;

    public string $description;

    public string $externalId;

    public string $id;

    public ContentMetadataDTO $metadata;

    public string $name;

    public string $scriptEngine;

    public string $state;

    public string $status;

    #[Format('int32')]
    public int $version;

    public string $virtualId;

    public DataDTO $data;
}
