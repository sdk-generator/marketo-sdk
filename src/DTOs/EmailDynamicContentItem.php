<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailDynamicContentItem extends DTO
{
    public string $content;

    public string $id;

    public string $segmentId;

    public string $segmentName;

    public string $type;
}
