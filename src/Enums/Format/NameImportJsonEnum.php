<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Format;

/**
 * Used by:
 * - Bulk.V1.Customobjects.ByApiName.ImportJson.Post.Query.Format
 * - Bulk.V1.LeadsJson.Post.Query.Format
 */
enum NameImportJsonEnum: string
{
    case Csv = 'csv';
    case Ssv = 'ssv';
    case Tsv = 'tsv';
}
