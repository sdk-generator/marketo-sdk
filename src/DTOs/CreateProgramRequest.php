<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CreateProgramRequestCosts, CreateProgramRequestTags};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateProgramRequest extends DTO
{
    #[Required]
    public string $channel;

    public CreateProgramRequestCosts $costs;

    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $name;

    public CreateProgramRequestTags $tags;

    #[Required]
    public string $type;
}
