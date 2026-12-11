<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Approval state of object type
 *
 * Used by:
 * - ObjectMetaData.State
 * - Rest.V1.Customobjects.SchemaJson.Get.Query.State
 * - Rest.V1.Customobjects.Schema.ByApiName.DescribeJson.Get.Query.State
 */
enum StateEnum: string
{
    case Approved = 'approved';
    case ApprovedWithDraft = 'approvedWithDraft';
    case Draft = 'draft';
}
