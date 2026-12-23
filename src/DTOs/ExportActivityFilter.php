<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{Integers, Strings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExportActivityFilter extends DTO
{
    public Integers $activityTypeIds;

    #[Required]
    public DateRange $createdAt;

    public Integers $primaryAttributeValueIds;

    public Strings $primaryAttributeValues;
}
