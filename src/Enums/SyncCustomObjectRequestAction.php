<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SyncCustomObjectRequestAction: string
{
    case CreateOnly = 'createOnly';
    case CreateOrUpdate = 'createOrUpdate';
    case UpdateOnly = 'updateOnly';
}
