<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum UpdateEmailComponentContentRequestType: string
{
    case DynamicContent = 'DynamicContent';
    case Snippet = 'Snippet';
    case Text = 'Text';
}
