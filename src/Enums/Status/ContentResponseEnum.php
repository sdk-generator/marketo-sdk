<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\Status;

/**
 * Status filter for draft or approved versions
 *
 * Used by:
 * - EmailTemplateContentResponse.Status
 * - EmailTemplateUsedByResponse.Status
 * - FormUsedByResponse.Status
 * - GetEmailFullContentResponse.Status
 * - LpFormResponse.Status
 * - LpTemplateGetContentResponse.Status
 * - ObjectMetaData.Version
 * - Rest.Asset.V1.Email.ByNameJson.Get.Query.Status
 * - Rest.Asset.V1.Email.IdJson.Get.Query.Status
 * - Rest.Asset.V1.Email.ById.ContentJson.Get.Query.Status
 * - Rest.Asset.V1.Email.ById.DynamicContent.ContentIdJson.Get.Query.Status
 * - Rest.Asset.V1.Email.ById.FullContentJson.Get.Query.Status
 * - and 24 more
 */
enum ContentResponseEnum: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
