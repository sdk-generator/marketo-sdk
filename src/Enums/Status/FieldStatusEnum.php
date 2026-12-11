<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Status of the operation performed on the record
 *
 * Used by:
 * - LeadFieldStatus.Status
 */
enum FieldStatusEnum: string
{
    case Created = 'created';
    case Updated = 'updated';
}
