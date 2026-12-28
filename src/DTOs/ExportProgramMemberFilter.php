<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{Integers, Strings};
use \MarketoSDK\Enums\ExportProgramMemberFilterNurtureCadence;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ExportProgramMemberFilter extends DTO
{
    public bool $isExhausted;

    public ExportProgramMemberFilterNurtureCadence $nurtureCadence;

    #[Format('int32')]
    public int $programId;

    public Integers $programIds;

    public Strings $statusNames;

    public DateRange $updatedAt;
}
