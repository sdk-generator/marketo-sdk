<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SyncNamedAccountListRequestAction: string
{
    case CreateOnly = 'createOnly';
    case UpdateOnly = 'updateOnly';
}
