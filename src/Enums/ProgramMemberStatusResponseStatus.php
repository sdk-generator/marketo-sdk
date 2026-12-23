<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum ProgramMemberStatusResponseStatus: string
{
    case Skipped = 'skipped';
    case Updated = 'updated';
}
