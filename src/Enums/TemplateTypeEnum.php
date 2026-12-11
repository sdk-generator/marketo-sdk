<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Type of template to create. Defaults to freeForm
 *
 * Used by:
 * - CreateLpTemplateRequest.TemplateType
 * - LpTemplateGetContentResponse.TemplateType
 * - LpTemplateResponse.TemplateType
 */
enum TemplateTypeEnum: string
{
    case FreeForm = 'freeForm';
    case Guided = 'guided';
}
