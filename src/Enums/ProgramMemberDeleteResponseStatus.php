<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum ProgramMemberDeleteResponseStatus: string
{
    case Deleted = 'deleted';
    case Skipped = 'skipped';
}
