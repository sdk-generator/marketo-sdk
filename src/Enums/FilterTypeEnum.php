<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Used by:
 * - Rest.Asset.V1.ProgramsJson.Get.Query.FilterType
 */
enum FilterTypeEnum: string
{
    case FolderId = 'folderId';
    case Id = 'id';
    case ProgramId = 'programId';
    case Workspace = 'workspace';
}
