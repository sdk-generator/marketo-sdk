<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Format;

/**
 * Used by:
 * - Bulk.V1.Program.ByProgramId.Members.ImportJson.Post.Query.Format
 */
enum MembersImportJsonEnum: string
{
    case CSV = 'CSV';
    case SSV = 'SSV';
    case TSV = 'TSV';
}
