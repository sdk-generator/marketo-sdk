<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum FilterType: string
{
    case FolderId = 'folderId';
    case Id = 'id';
    case ProgramId = 'programId';
    case Workspace = 'workspace';
}
