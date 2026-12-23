<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum EmailTemplateContentResponseStatus: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
