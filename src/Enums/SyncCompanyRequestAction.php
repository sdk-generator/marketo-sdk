<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SyncCompanyRequestAction: string
{
    case CreateOnly = 'createOnly';
    case CreateOrUpdate = 'createOrUpdate';
    case UpdateOnly = 'updateOnly';
}
