<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReArrangeRequestPositions;
use \SDKRuntime\Models\DTO;

final class ReArrangeRequest extends DTO
{
    public ReArrangeRequestPositions $positions;
}
