<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum UpdateEmailDynamicContentRequestType: string
{
    case DynamicContent = 'DynamicContent';
    case Snippet = 'Snippet';
    case Text = 'Text';
}
