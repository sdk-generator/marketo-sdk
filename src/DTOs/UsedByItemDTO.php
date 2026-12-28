<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UsedByItemDTO extends DTO
{
    public AppDataDTO $appData;

    public string $channel;

    public string $contentType;

    public string $externalId;

    public string $id;

    public string $name;
}
