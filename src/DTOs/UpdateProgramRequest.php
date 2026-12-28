<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{CostRequestArray, TagRequestArray};
use \SDKRuntime\Models\DTO;

final class UpdateProgramRequest extends DTO
{
    public string $channel;

    public CostRequestArray $costs;

    public bool $costsDestructiveUpdate;

    public string $description;

    public string $endDate;

    public string $name;

    public string $startDate;

    public TagRequestArray $tags;
}
