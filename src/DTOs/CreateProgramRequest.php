<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CostRequestArray, TagRequestArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateProgramRequest extends DTO
{
    #[Required]
    public string $channel;

    public CostRequestArray $costs;

    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $name;

    public TagRequestArray $tags;

    #[Required]
    public string $type;
}
