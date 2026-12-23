<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ContentMetadataDTO extends DTO
{
    public string $createdAt;

    public string $createdBy;

    public string $createdByAepId;

    public string $createdById;

    public string $modifiedAt;

    public string $modifiedBy;

    public string $modifiedByAepId;

    public string $modifiedById;
}
