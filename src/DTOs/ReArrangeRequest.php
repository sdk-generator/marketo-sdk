<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UpdateFieldPositionArray;
use \SDKRuntime\Models\DTO;

final class ReArrangeRequest extends DTO
{
    public UpdateFieldPositionArray $positions;
}
