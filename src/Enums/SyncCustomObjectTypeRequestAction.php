<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SyncCustomObjectTypeRequestAction: string
{
    case CreateOnly = 'createOnly';
    case CreateOrUpdate = 'createOrUpdate';
    case UpdateOnly = 'updateOnly';
}
