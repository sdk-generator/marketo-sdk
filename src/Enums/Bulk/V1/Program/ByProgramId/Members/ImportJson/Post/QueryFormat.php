<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Bulk\V1\Program\ByProgramId\Members\ImportJson\Post;

enum QueryFormat: string
{
    case CSV = 'CSV';
    case SSV = 'SSV';
    case TSV = 'TSV';
}
